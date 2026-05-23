/**
 * CSRF Token Handler
 * 
 * This script automatically handles CSRF token mismatches by:
 * 1. Intercepting fetch requests
 * 2. Detecting 419 (CSRF token mismatch) errors
 * 3. Refreshing the CSRF token
 * 4. Retrying the original request with the new token
 */

(function() {
    'use strict';

    // Store original fetch function
    const originalFetch = window.fetch;

    // Track if we're currently refreshing the token to prevent infinite loops
    let isRefreshingToken = false;
    let refreshPromise = null;

    /**
     * Get CSRF token from meta tag
     */
    function getCsrfToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        return metaTag ? metaTag.getAttribute('content') : null;
    }

    /**
     * Update CSRF token in meta tag
     */
    function updateCsrfToken(newToken) {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            metaTag.setAttribute('content', newToken);
        }
    }

    /**
     * Refresh CSRF token from server
     */
    async function refreshCsrfToken() {
        if (isRefreshingToken && refreshPromise) {
            return refreshPromise;
        }

        isRefreshingToken = true;
        refreshPromise = (async () => {
            try {
                const response = await originalFetch('/csrf-token', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                });

                if (!response.ok) {
                    throw new Error(`Failed to refresh CSRF token: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.success && data.token) {
                    updateCsrfToken(data.token);
                    return data.token;
                } else {
                    throw new Error('Invalid token response from server');
                }
            } catch (error) {
                console.error('Error refreshing CSRF token:', error);
                throw error;
            } finally {
                isRefreshingToken = false;
                refreshPromise = null;
            }
        })();

        return refreshPromise;
    }

    /**
     * Check if response indicates CSRF token mismatch
     */
    function isCsrfError(response) {
        return response.status === 419 || 
               (response.status === 403 && response.headers.get('X-CSRF-TOKEN'));
    }

    /**
     * Update CSRF token in request headers or body
     */
    async function updateRequestWithToken(requestInit, newToken) {
        const updatedInit = { ...requestInit };

        // Update headers if they exist
        if (updatedInit.headers) {
            const headers = new Headers(updatedInit.headers);
            
            // Update X-CSRF-TOKEN header
            if (headers.has('X-CSRF-TOKEN')) {
                headers.set('X-CSRF-TOKEN', newToken);
            }
            
            updatedInit.headers = headers;
        } else {
            updatedInit.headers = new Headers();
            updatedInit.headers.set('X-CSRF-TOKEN', newToken);
        }

        // Update FormData if it exists
        if (updatedInit.body instanceof FormData) {
            if (updatedInit.body.has('_token')) {
                updatedInit.body.set('_token', newToken);
            }
        }
        // Update JSON body if it exists
        else if (updatedInit.body && typeof updatedInit.body === 'string') {
            try {
                const contentType = updatedInit.headers?.get('Content-Type') || '';
                if (contentType.includes('application/json')) {
                    const jsonData = JSON.parse(updatedInit.body);
                    if (jsonData._token !== undefined) {
                        jsonData._token = newToken;
                    }
                    updatedInit.body = JSON.stringify(jsonData);
                }
            } catch (e) {
                // If parsing fails, keep original body
                console.warn('Failed to parse JSON body for token update:', e);
            }
        }

        return updatedInit;
    }

    /**
     * Intercept fetch requests to handle CSRF token mismatches
     */
    window.fetch = async function(input, init = {}) {
        // Ensure we have a CSRF token in headers for POST/PUT/DELETE/PATCH requests
        const method = (init.method || 'GET').toUpperCase();
        const needsCsrf = ['POST', 'PUT', 'DELETE', 'PATCH'].includes(method);

        if (needsCsrf) {
            const token = getCsrfToken();
            if (token) {
                // Ensure headers object exists
                if (!init.headers) {
                    init.headers = new Headers();
                } else if (!(init.headers instanceof Headers)) {
                    init.headers = new Headers(init.headers);
                }

                // Add CSRF token if not already present
                if (!init.headers.has('X-CSRF-TOKEN')) {
                    init.headers.set('X-CSRF-TOKEN', token);
                }
            }
        }

        // Make the original request
        let response = await originalFetch(input, init);

        // Check for CSRF token mismatch
        if (isCsrfError(response)) {
            // Clone the response to read it without consuming the stream
            const clonedResponse = response.clone();
            
            try {
                // Try to refresh the token
                const newToken = await refreshCsrfToken();
                
                // Update the request with the new token
                const updatedInit = await updateRequestWithToken(init, newToken);
                
                // Retry the original request with the new token
                response = await originalFetch(input, updatedInit);
                
                // If it still fails, log and return the error
                if (isCsrfError(response)) {
                    console.error('CSRF token refresh failed. Request still returning 419.');
                    // Try to show user-friendly error
                    try {
                        const errorData = await response.clone().json();
                        if (errorData.message) {
                            console.error('Error message:', errorData.message);
                        }
                    } catch (e) {
                        // Ignore JSON parse errors
                    }
                } else {
                    console.log('CSRF token refreshed and request retried successfully');
                }
            } catch (refreshError) {
                console.error('Failed to refresh CSRF token:', refreshError);
                
                // If refresh fails, try to show a user-friendly error
                try {
                    const errorText = await clonedResponse.text();
                    if (errorText.includes('CSRF token mismatch') || errorText.includes('419')) {
                        // Show user-friendly notification
                        if (typeof showToast === 'function') {
                            showToast('Error', 'Session expired. Please refresh the page and try again.', 'error');
                        } else if (typeof showError === 'function') {
                            showError('Session expired. Please refresh the page and try again.');
                        } else {
                            alert('Session expired. Please refresh the page and try again.');
                        }
                    }
                } catch (e) {
                    // Ignore errors reading response
                }
            }
        }

        return response;
    };

    // Expose utility functions for manual use if needed
    window.CsrfHandler = {
        refresh: refreshCsrfToken,
        getToken: getCsrfToken,
        updateToken: updateCsrfToken
    };

    console.log('CSRF Token Handler initialized');
})();

