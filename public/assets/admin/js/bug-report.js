/**
 * Bug Report Modal JavaScript
 * Handles screenshot capture, image upload, and bug report submission
 */

class BugReport {
    constructor() {
        this.selectedImage = null;
        this.isScreenshotMode = false;
        this.init();
    }

    init() {
        this.attachDropZoneListeners();
        this.attachModalEventListeners();
    }

    // Modal Functions
    openBugReportModal() {
        const modal = document.getElementById('bugReportModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Auto-fill browser info
            const browserInfo = document.getElementById('browserInfo');
            if (browserInfo && !browserInfo.value) {
                browserInfo.value = this.getBrowserInfo();
            }
        }
    }

    closeBugReportModal() {
        const modal = document.getElementById('bugReportModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
            
            // Reset form
            document.getElementById('bugReportForm').reset();
            
            // Completely clean up image data to prevent corruption
            this.removeImage();
            
            // Additional cleanup to prevent data persistence
            const previewImg = document.getElementById('previewImg');
            if (previewImg) {
                this.cleanImageElement(previewImg);
            }
            
            // Ensure "Take Screenshot" button is visible when modal is closed
            const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
            if (takeScreenshotBtn) {
                takeScreenshotBtn.style.display = 'flex';
                takeScreenshotBtn.classList.remove('hidden');
                takeScreenshotBtn.innerHTML = '<i class="fas fa-camera"></i><span>Take Screenshot</span>';
                takeScreenshotBtn.disabled = false;
            }
            
            // Reset screenshot mode
            this.isScreenshotMode = false;
            
            console.log('Modal closed and image data cleaned');
        }
    }

    getBrowserInfo() {
        const userAgent = navigator.userAgent;
        const screenRes = `${screen.width}x${screen.height}`;
        const platform = navigator.platform;
        
        // Simple browser detection
        let browser = 'Unknown';
        if (userAgent.includes('Chrome')) browser = 'Chrome';
        else if (userAgent.includes('Firefox')) browser = 'Firefox';
        else if (userAgent.includes('Safari')) browser = 'Safari';
        else if (userAgent.includes('Edge')) browser = 'Edge';
        
        return `${browser}, ${platform}, ${screenRes}`;
    }

    // Screenshot Capture Functions
    async initiateScreenshotCapture() {
        try {
            // Show loading state on the button
            const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
            const originalText = takeScreenshotBtn.innerHTML;
            takeScreenshotBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Capturing...</span>';
            takeScreenshotBtn.disabled = true;
            
            // Directly capture the current page without closing modal
            await this.captureCurrentDocument();
            
        } catch (error) {
            console.error('Screenshot capture failed:', error);
            this.showNotification('Failed to capture screenshot. Please try again.', 'error');
            
            // Reset button state
            const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
            if (takeScreenshotBtn) {
                takeScreenshotBtn.innerHTML = originalText;
                takeScreenshotBtn.disabled = false;
            }
        }
    }

    cancelScreenshotCapture() {
        // Reset screenshot mode and hide any floating elements
            this.isScreenshotMode = false;

            const floatingBtn = document.getElementById('floatingScreenshotBtn');
            if (floatingBtn) {
                floatingBtn.classList.add('hidden');
            }
            
        this.showNotification('Screenshot capture cancelled.', 'warning');
    }

    // This method is kept for backward compatibility but redirects to the new direct capture
    async captureScreenshotFromFloating() {
        // Redirect to the new direct capture method
        await this.initiateScreenshotCapture();
    }

    async captureCurrentDocument() {
        try {
            console.log('Starting direct page capture...');
            
            // Temporarily hide the modal to capture the underlying page
            const modal = document.getElementById('bugReportModal');
            const modalWasVisible = modal && !modal.classList.contains('hidden');
            
            if (modalWasVisible) {
                modal.style.display = 'none';
                // Wait a moment for the modal to be hidden
                await new Promise(resolve => setTimeout(resolve, 100));
            }
            
            // Create a canvas to capture the entire document
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            
            // Set canvas size to match the full document dimensions
            const fullWidth = Math.max(document.documentElement.scrollWidth, document.documentElement.offsetWidth, window.innerWidth);
            const fullHeight = Math.max(document.documentElement.scrollHeight, document.documentElement.offsetHeight, window.innerHeight);
            
            canvas.width = fullWidth;
            canvas.height = fullHeight;
            
            // Fill with white background
            ctx.fillStyle = 'white';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            // Try capture approaches (prioritizing html2canvas to avoid browser permission dialogs)
            let captureSuccessful = false;
            
            // Approach 1: Capture the entire document element with html2canvas (best approach)
            if (typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting full document capture with html2canvas...');
                    const fullCanvas = await html2canvas(document.documentElement, {
                        scale: 0.8, // Good balance between quality and performance
                        useCORS: true,
                        allowTaint: true,
                        backgroundColor: '#ffffff',
                        logging: false,
                        // Remove width/height constraints to capture full document
                        // width: window.innerWidth,
                        // height: window.innerHeight,
                        scrollX: 0, // Start from top-left
                        scrollY: 0, // Start from top-left
                        x: 0,
                        y: 0,
                        ignoreElements: function(element) {
                            // Ignore problematic elements
                            return element.tagName === 'IMG' && element.src.includes('ui-avatars.com') ||
                                   element.classList.contains('floating-screenshot-btn') ||
                                   element.id === 'floatingScreenshotBtn';
                        },
                        onclone: function(clonedDoc) {
                            // Reset scroll position to capture from top
                            clonedDoc.documentElement.scrollTop = 0;
                            clonedDoc.documentElement.scrollLeft = 0;
                            clonedDoc.body.scrollTop = 0;
                            clonedDoc.body.scrollLeft = 0;
                        }
                    });
                    
                    console.log('Full document capture successful');
                    ctx.drawImage(fullCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (fullError) {
                    console.error('Full document capture failed:', fullError);
                }
            }
            
            // Approach 2: Try capturing just the viewport area with specific positioning
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting viewport area capture...');
                    const viewportCanvas = await html2canvas(document.body, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Remove viewport constraints to capture full body
                        // width: window.innerWidth,
                        // height: window.innerHeight,
                        x: 0,
                        y: 0,
                        backgroundColor: '#ffffff',
                        logging: false,
                        scrollX: 0,
                        scrollY: 0,
                        ignoreElements: function(element) {
                            return element.tagName === 'IMG' && element.src.includes('ui-avatars.com') ||
                                   element.classList.contains('floating-screenshot-btn') ||
                                   element.id === 'floatingScreenshotBtn';
                        }
                    });
                    
                    console.log('Viewport area capture successful');
                    ctx.drawImage(viewportCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (viewportError) {
                    console.error('Viewport area capture failed:', viewportError);
                }
            }
            
            // Approach 3: Try capturing the main content area
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting main content capture...');
                    const mainContent = document.querySelector('main') || document.querySelector('.main-content') || document.querySelector('#app') || document.body;
                    
                    const contentCanvas = await html2canvas(mainContent, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Use full document dimensions
                        width: fullWidth,
                        height: fullHeight,
                        x: 0,
                        y: 0,
                        backgroundColor: '#ffffff',
                        logging: false,
                        scrollX: 0,
                        scrollY: 0
                    });
                    
                    console.log('Main content capture successful');
                    ctx.drawImage(contentCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (contentError) {
                    console.error('Main content capture failed:', contentError);
                }
            }
            
            // Approach 4: Try using a different method - create a full document container
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting full document container capture...');
                    
                    // Create a temporary container that represents the full document
                    const tempContainer = document.createElement('div');
                    tempContainer.style.position = 'absolute';
                    tempContainer.style.top = '0';
                    tempContainer.style.left = '0';
                    tempContainer.style.width = fullWidth + 'px';
                    tempContainer.style.height = fullHeight + 'px';
                    tempContainer.style.overflow = 'visible'; // Allow full content to be visible
                    tempContainer.style.backgroundColor = '#ffffff';
                    
                    // Clone the body content and position it to show the current viewport
                    const bodyClone = document.body.cloneNode(true);
                    bodyClone.style.position = 'absolute';
                    bodyClone.style.top = '0px'; // Start from top
                    bodyClone.style.left = '0px'; // Start from left
                    bodyClone.style.width = document.body.scrollWidth + 'px';
                    bodyClone.style.height = document.body.scrollHeight + 'px';
                    
                    tempContainer.appendChild(bodyClone);
                    document.body.appendChild(tempContainer);
                    
                    const containerCanvas = await html2canvas(tempContainer, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Use full document dimensions
                        width: fullWidth,
                        height: fullHeight,
                        backgroundColor: '#ffffff',
                        logging: false
                    });
                    
                    // Clean up
                    document.body.removeChild(tempContainer);
                    
                    console.log('Viewport container capture successful');
                    ctx.drawImage(containerCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (containerError) {
                    console.error('Viewport container capture failed:', containerError);
                }
            }
            
            // Approach 5: Use Canvas API to draw page elements (fallback)
            if (!captureSuccessful) {
                try {
                    console.log('Attempting Canvas API capture...');
                    await this.captureWithCanvasAPI(ctx, canvas.width, canvas.height);
                    captureSuccessful = true;
                } catch (canvasError) {
                    console.error('Canvas API capture failed:', canvasError);
                }
            }
            
            // Approach 2: Try capturing just the viewport area with specific positioning
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting viewport area capture...');
                    const viewportCanvas = await html2canvas(document.body, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Use full document dimensions
                        width: fullWidth,
                        height: fullHeight,
                        x: window.scrollX,
                        y: window.scrollY,
                        backgroundColor: '#ffffff',
                        logging: false,
                        scrollX: window.scrollX,
                        scrollY: window.scrollY,
                        ignoreElements: function(element) {
                            return element.tagName === 'IMG' && element.src.includes('ui-avatars.com');
                        }
                    });
                    
                    console.log('Viewport area capture successful');
                    ctx.drawImage(viewportCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (viewportError) {
                    console.error('Viewport area capture failed:', viewportError);
                }
            }
            
            // Approach 3: Try capturing the main content area
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting main content capture...');
                    const mainContent = document.querySelector('main') || document.querySelector('.main-content') || document.querySelector('#app') || document.body;
                    
                    const contentCanvas = await html2canvas(mainContent, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Use full document dimensions
                        width: fullWidth,
                        height: fullHeight,
                        x: 0,
                        y: 0,
                        backgroundColor: '#ffffff',
                        logging: false,
                        scrollX: 0,
                        scrollY: 0
                    });
                    
                    console.log('Main content capture successful');
                    ctx.drawImage(contentCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (contentError) {
                    console.error('Main content capture failed:', contentError);
                }
            }
            
            // Approach 3.5: Try capturing with a different method - create a viewport container
            if (!captureSuccessful && typeof html2canvas !== 'undefined' && html2canvas) {
                try {
                    console.log('Attempting viewport container capture...');
                    
                    // Create a temporary container that represents the current viewport
                    const tempContainer = document.createElement('div');
                    tempContainer.style.position = 'absolute';
                    tempContainer.style.top = '0';
                    tempContainer.style.left = '0';
                    tempContainer.style.width = window.innerWidth + 'px';
                    tempContainer.style.height = window.innerHeight + 'px';
                    tempContainer.style.overflow = 'hidden';
                    tempContainer.style.backgroundColor = '#ffffff';
                    
                    // Clone the body content and position it to show the current viewport
                    const bodyClone = document.body.cloneNode(true);
                    bodyClone.style.position = 'absolute';
                    bodyClone.style.top = '0px'; // Start from top
                    bodyClone.style.left = '0px'; // Start from left
                    bodyClone.style.width = document.body.scrollWidth + 'px';
                    bodyClone.style.height = document.body.scrollHeight + 'px';
                    
                    tempContainer.appendChild(bodyClone);
                    document.body.appendChild(tempContainer);
                    
                    const containerCanvas = await html2canvas(tempContainer, {
                        useCORS: true,
                        allowTaint: true,
                        scale: 1,
                        // Use full document dimensions
                        width: fullWidth,
                        height: fullHeight,
                        backgroundColor: '#ffffff',
                        logging: false
                    });
                    
                    // Clean up
                    document.body.removeChild(tempContainer);
                    
                    console.log('Viewport container capture successful');
                    ctx.drawImage(containerCanvas, 0, 0);
                    captureSuccessful = true;
                } catch (containerError) {
                    console.error('Viewport container capture failed:', containerError);
                }
            }
            
            // Skip native screenshot to avoid browser permission dialogs
            
            // Approach 5: If all else fails, use fallback
            if (!captureSuccessful) {
                console.log('All capture methods failed, using fallback...');
                await this.createPageRepresentation(ctx, canvas.width, canvas.height);
            }
            
            // Check if canvas has content before converting
            const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            const hasContent = imageData.data.some(channel => channel !== 0);
            
            if (!hasContent) {
                console.warn('Canvas appears to be empty!');
                this.showNotification('Screenshot capture resulted in empty image. Please try again.', 'warning');
                return;
            }
            
            // Convert canvas to blob
            canvas.toBlob(async (blob) => {
                if (blob && blob.size > 0) {
                    // Create a File object from the blob
                    const file = new File([blob], 'screenshot.png', { type: 'image/png' });
                    
                    // Store the captured image globally
                    this.selectedImage = file;
                    
                    // Play MacBook screenshot sound
                    this.playMacBookScreenshotSound();
                    
                    // Show success message
                    this.showNotification('Screenshot captured successfully!', 'success');
                    
                    // Handle the image directly in the current modal
                    this.handleImageFile(file);
                    
                    // Reset button state
                    const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
                    if (takeScreenshotBtn) {
                        takeScreenshotBtn.innerHTML = '<i class="fas fa-camera"></i><span>Take Screenshot</span>';
                        takeScreenshotBtn.disabled = false;
                    }
                    
                } else {
                    console.error('Failed to create blob from canvas or blob is empty');
                    this.showNotification('Failed to capture screenshot: Empty image data.', 'error');
                    
                    // Reset button state on error
                    const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
                    if (takeScreenshotBtn) {
                        takeScreenshotBtn.innerHTML = '<i class="fas fa-camera"></i><span>Take Screenshot</span>';
                        takeScreenshotBtn.disabled = false;
                    }
                }
            }, 'image/png', 0.9);

        } catch (error) {
            console.error('Document capture failed:', error);
            
            // Restore modal if it was hidden
            const modal = document.getElementById('bugReportModal');
            if (modal && modal.style.display === 'none') {
                modal.style.display = '';
            }
            
            throw error;
        } finally {
            // Always restore the modal visibility after capture attempt
            const modal = document.getElementById('bugReportModal');
            if (modal && modal.style.display === 'none') {
                modal.style.display = '';
            }
        }
    }

    async createPageRepresentation(ctx, width, height) {
        // Create a visual representation of the current page
        const pageTitle = document.title || 'Current Page';
        const currentUrl = window.location.href;
        
        // Draw a simple page representation
        ctx.fillStyle = '#f8f9fa';
        ctx.fillRect(0, 0, width, height);
        
        // Draw border
        ctx.strokeStyle = '#dee2e6';
        ctx.lineWidth = 2;
        ctx.strokeRect(10, 10, width - 20, height - 20);
        
        // Draw title
        ctx.fillStyle = '#212529';
        ctx.font = 'bold 24px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('Page Screenshot', width / 2, 60);
        
        // Draw URL
        ctx.fillStyle = '#6c757d';
        ctx.font = '16px Arial';
        ctx.fillText(currentUrl, width / 2, 90);
        
        // Draw page title
        ctx.fillStyle = '#495057';
        ctx.font = '18px Arial';
        ctx.fillText(pageTitle, width / 2, 120);
        
        // Draw some content representation
        ctx.fillStyle = '#6c757d';
        ctx.font = '14px Arial';
        ctx.textAlign = 'left';
        
        const contentLines = [
            'This is a visual representation of the current page.',
            'The actual page content would be captured here.',
            'Timestamp: ' + new Date().toLocaleString(),
            'Viewport: ' + width + 'x' + height
        ];
        
        contentLines.forEach((line, index) => {
            ctx.fillText(line, 50, 180 + (index * 25));
        });
    }

    openBugReportModalWithImage(file) {
        const modal = document.getElementById('bugReportModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Auto-fill browser info
            const browserInfo = document.getElementById('browserInfo');
            if (browserInfo && !browserInfo.value) {
                browserInfo.value = this.getBrowserInfo();
            }
            
            // Handle the image immediately after modal opens
            this.handleImageFile(file);
        }
    }

    // Image Handling Functions
    handleImageFile(file) {
        // Check file size (10MB limit)
        if (file.size > 10 * 1024 * 1024) {
            alert('File size must be less than 10MB.');
            return;
        }

        this.selectedImage = file;
        
        // Create a fresh FileReader to prevent data corruption
        const reader = new FileReader();
        
        // Ensure FileReader is in a clean state
        reader.onload = null;
        reader.onerror = null;
        reader.onload = (e) => {
            // Find the existing elements
            const dropZoneContent = document.getElementById('dropZoneContent');
            const imagePreview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');
            
            if (previewImg) {
                console.log('Setting image source:', e.target.result.substring(0, 50) + '...');
                
                // Completely clean the image element before setting new data
                this.cleanImageElement(previewImg);
                
                // Validate the base64 data before setting
                const base64Data = e.target.result;
                console.log('Base64 data length:', base64Data.length);
                console.log('Base64 data starts with:', base64Data.substring(0, 50));
                
                // Validate base64 data
                if (!this.validateAndCleanBase64(base64Data)) {
                    console.error('Base64 data validation failed');
                    alert('Invalid or corrupted image data. Please try a different image.');
                    return;
                }
                
                // Set the image source with a small delay to ensure clean state
                setTimeout(() => {
                    previewImg.src = base64Data;
                    console.log('Image src set after cleanup delay');
                    
                    // Add a backup mechanism - if image doesn't render, recreate the entire preview
                    setTimeout(() => {
                        if (previewImg.naturalWidth > 0 && previewImg.offsetWidth === 0) {
                            console.log('Image loaded but not rendered, recreating preview container...');
                            this.recreateImagePreview(base64Data);
                        }
                    }, 100);
                }, 10);
                
                // Reset and apply proper styles for full-height display with no gaps
                previewImg.style.display = 'block';
                previewImg.style.visibility = 'visible';
                previewImg.style.width = '100%';
                previewImg.style.height = 'auto';
                previewImg.style.margin = '0';
                previewImg.style.padding = '0';
                previewImg.style.border = 'none';
                previewImg.style.outline = 'none';
                previewImg.style.boxShadow = 'none';
                previewImg.style.borderRadius = '0';
                previewImg.style.maxWidth = 'none';
                previewImg.style.maxHeight = 'none';
                previewImg.style.objectFit = 'contain';
                previewImg.style.objectPosition = 'top left';
                previewImg.style.verticalAlign = 'top';
                previewImg.style.backgroundColor = 'transparent';
                
                // Ensure proper classes
                previewImg.classList.remove('hidden');
                previewImg.classList.add('block');
                
                // Force apply styles after a delay to override any blocking styles
                setTimeout(() => {
                    this.forceApplyImageStyles(previewImg);
                }, 100);
                
                // Ensure the image loads properly
                previewImg.onload = () => {
                    console.log('Image loaded successfully in preview');
                    console.log('Image dimensions:', previewImg.naturalWidth, 'x', previewImg.naturalHeight);
                    
                    // Force apply styles after image loads to override any blocking styles
                    this.forceApplyImageStyles(previewImg);
                    console.log('Image element computed styles:', {
                        display: window.getComputedStyle(previewImg).display,
                        visibility: window.getComputedStyle(previewImg).visibility,
                        width: window.getComputedStyle(previewImg).width,
                        height: window.getComputedStyle(previewImg).height,
                        opacity: window.getComputedStyle(previewImg).opacity
                    });
                    
                    // Check if image is actually visible
                    if (previewImg.naturalWidth === 0 || previewImg.naturalHeight === 0) {
                        console.error('Image has zero dimensions - likely corrupted data');
                        alert('Image appears to be corrupted. Please try a different image.');
                        return;
                    }
                    
                    // Force aggressive re-render and visibility with no gaps
                    previewImg.style.transform = 'translateZ(0)';
                    previewImg.style.display = 'block';
                    previewImg.style.visibility = 'visible';
                    previewImg.style.opacity = '1';
                    previewImg.style.width = '100%';
                    previewImg.style.height = 'auto';
                    previewImg.style.margin = '0';
                    previewImg.style.padding = '0';
                    previewImg.style.border = 'none';
                    previewImg.style.outline = 'none';
                    previewImg.style.boxShadow = 'none';
                    previewImg.style.borderRadius = '0';
                    previewImg.style.maxWidth = 'none';
                    previewImg.style.maxHeight = 'none';
                    previewImg.style.objectFit = 'contain';
                    previewImg.style.objectPosition = 'top left';
                    previewImg.style.verticalAlign = 'top';
                    previewImg.style.backgroundColor = 'transparent';
                    
                    // Force multiple reflows to ensure rendering
                    previewImg.offsetHeight;
                    previewImg.offsetWidth;
                    previewImg.getBoundingClientRect();
                    
                    // Additional force render after a brief delay
                    setTimeout(() => {
                        previewImg.style.transform = 'translateZ(0) scale(1)';
                        previewImg.offsetHeight;
                        console.log('Force render applied');
                    }, 10);
                };
                previewImg.onerror = (error) => {
                    console.error('Image failed to load in preview:', error);
                    console.error('Image src:', previewImg.src.substring(0, 100) + '...');
                    console.error('Base64 data validation failed');
                    alert('Failed to load image. The image data may be corrupted.');
                };
                
                // Force image to load by setting src again after a brief delay
                setTimeout(() => {
                    if (previewImg.src && previewImg.naturalWidth === 0) {
                        console.log('Forcing image reload...');
                        const currentSrc = previewImg.src;
                        previewImg.src = '';
                        previewImg.src = currentSrc;
                    }
                }, 50);
                
                // Additional validation and retry mechanism
                setTimeout(() => {
                    if (previewImg.naturalWidth === 0 && previewImg.src) {
                        console.log('Image still not loaded, attempting to recreate...');
                        
                        // Try to recreate the image element
                        const newImg = new Image();
                        newImg.onload = () => {
                            console.log('New image loaded successfully');
                            previewImg.src = newImg.src;
                        };
                        newImg.onerror = () => {
                            console.error('Failed to load image even with new Image object');
                            alert('Unable to load image. Please try a different image file.');
                        };
                        newImg.src = base64Data;
                    }
                }, 200);
                
                // Check if image is visually rendered after a delay
                setTimeout(() => {
                    const computedStyle = window.getComputedStyle(previewImg);
                    const isVisible = computedStyle.display !== 'none' && 
                                    computedStyle.visibility !== 'hidden' && 
                                    computedStyle.opacity !== '0' &&
                                    previewImg.naturalWidth > 0;
                    
                    if (!isVisible) {
                        console.log('Image not visually rendered, attempting DOM replacement...');
                        
                        // Create a completely new image element
                        const newImgElement = document.createElement('img');
                        newImgElement.id = 'previewImg';
                        newImgElement.className = 'max-w-full max-h-screen mx-auto rounded-lg shadow-md';
                        newImgElement.alt = 'Screenshot preview';
                        newImgElement.src = base64Data;
                        
                        // Replace the old element
                        const imagePreview = document.getElementById('imagePreview');
                        const flexContainer = imagePreview.querySelector('div');
                        if (flexContainer) {
                            const oldImg = flexContainer.querySelector('#previewImg');
                            if (oldImg) {
                                flexContainer.replaceChild(newImgElement, oldImg);
                                console.log('Image element replaced successfully');
                            }
                        }
                    }
                }, 500);
                
                // Hide drop zone content, show preview
                if (dropZoneContent) {
                    dropZoneContent.style.display = 'none';
                    dropZoneContent.style.visibility = 'hidden';
                    dropZoneContent.classList.add('hidden');
                    dropZoneContent.classList.remove('block');
                }
                if (imagePreview) {
                    imagePreview.style.display = 'block';
                    imagePreview.style.visibility = 'visible';
                    imagePreview.classList.remove('hidden');
                    imagePreview.classList.add('block');
                    
                    // Add scroll event listener to hide scroll hint
                    const scrollContainer = imagePreview.querySelector('.screenshot-preview-container');
                    const scrollHint = imagePreview.querySelector('.scroll-hint');
                    
                    if (scrollContainer && scrollHint) {
                        scrollContainer.addEventListener('scroll', () => {
                            scrollHint.style.opacity = '0';
                            setTimeout(() => {
                                scrollHint.style.display = 'none';
                            }, 300);
                        }, { once: true });
                    }
                }
                
                // Ensure the container is properly displayed
                const container = imagePreview.querySelector('.relative');
                if (container) {
                    container.style.display = 'block';
                    container.style.width = '100%';
                    container.style.height = '100%';
                }
                
                // Hide the "Take Screenshot" button when image is previewed
                const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
                if (takeScreenshotBtn) {
                    takeScreenshotBtn.style.display = 'none';
                    takeScreenshotBtn.classList.add('hidden');
                }
                
                // Force a reflow to ensure changes take effect
                if (dropZoneContent) dropZoneContent.offsetHeight;
                if (imagePreview) imagePreview.offsetHeight;
                
                // Additional debugging
                setTimeout(() => {
                    console.log('Image element after load:', {
                        src: previewImg.src.substring(0, 50) + '...',
                        display: previewImg.style.display,
                        visibility: previewImg.style.visibility,
                        naturalWidth: previewImg.naturalWidth,
                        naturalHeight: previewImg.naturalHeight,
                        clientWidth: previewImg.clientWidth,
                        clientHeight: previewImg.clientHeight
                    });
                }, 100);
            } else {
                console.error('Preview image element not found');
            }
        };
        reader.onerror = (error) => {
            console.error('FileReader error:', error);
            alert('Error reading image file!');
        };
        reader.readAsDataURL(file);
    }

    removeImage() {
        this.selectedImage = null;
        
        // Clear the file input
        const imageInput = document.getElementById('imageInput');
        if (imageInput) {
            imageInput.value = '';
        }
        
        // Completely reset the image element to prevent data corruption
        const previewImg = document.getElementById('previewImg');
        if (previewImg) {
            // Remove all event listeners
            previewImg.onload = null;
            previewImg.onerror = null;
            
            // Clear the src completely
            previewImg.src = '';
            previewImg.removeAttribute('src');
            
            // Reset all styles
            previewImg.style.cssText = '';
            previewImg.className = 'w-full h-auto mx-auto rounded-lg shadow-sm';
            
            // Reset classes
            previewImg.classList.remove('block', 'hidden');
            previewImg.classList.add('hidden');
            
            // Force garbage collection of image data
            previewImg.removeAttribute('src');
            
            console.log('Image element completely reset');
        }
        
        // Show the "Take Screenshot" button again when image is removed
        const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
        if (takeScreenshotBtn) {
            takeScreenshotBtn.style.display = 'flex';
            takeScreenshotBtn.classList.remove('hidden');
        }
        
            // Reset the drop zone to original content with new enhanced structure
            const dropZone = document.getElementById('imageDropZone');
            if (dropZone) {
                dropZone.innerHTML = `
                <div id="dropZoneContent">
                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                    <p class="text-gray-600 mb-2">Drag and drop an image here, or click to select</p>
                    <p class="text-sm text-gray-500">PNG, JPG, GIF up to 10MB</p>
                </div>
                <div id="imagePreview" class="hidden h-full">
                    <div class="relative w-full h-full bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 overflow-hidden">
                        <div class="absolute inset-0 overflow-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 screenshot-preview-container" style="padding: 0; margin: 0;">
                            <img id="previewImg" class="w-full h-auto block" alt="Screenshot preview" style="margin: 0; padding: 0; border: none; display: block; width: 100%; height: auto;">
                        </div>
                        <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm rounded-full p-1 shadow-md z-10">
                            <button type="button" onclick="removeImage(); event.stopPropagation();" class="text-red-600 hover:text-red-800 text-sm p-1 rounded-full hover:bg-red-50 transition-colors">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                        <div class="absolute bottom-2 left-2 bg-white/90 backdrop-blur-sm rounded-lg px-2 py-1 text-xs text-gray-600 shadow-md scroll-hint z-10">
                            <i class="fas fa-arrows-alt-v mr-1"></i>Scroll to view full image
                        </div>
                    </div>
                </div>
            `;
            
            // Re-attach event listeners
            this.attachDropZoneListeners();
            
            // Show drop zone content and hide image preview
            const dropZoneContent = document.getElementById('dropZoneContent');
            const imagePreview = document.getElementById('imagePreview');
            
            if (dropZoneContent) {
                dropZoneContent.style.display = 'block';
                dropZoneContent.style.visibility = 'visible';
                dropZoneContent.classList.remove('hidden');
                dropZoneContent.classList.add('block');
            }
            
            if (imagePreview) {
                imagePreview.style.display = 'none';
                imagePreview.style.visibility = 'hidden';
                imagePreview.classList.add('hidden');
                imagePreview.classList.remove('block');
            }
            
            // Ensure the "Take Screenshot" button is visible after reset
            const takeScreenshotBtn = document.querySelector('button[onclick="initiateScreenshotCapture()"]');
            if (takeScreenshotBtn) {
                takeScreenshotBtn.style.display = 'flex';
                takeScreenshotBtn.classList.remove('hidden');
            }
        }
    }

    // Drop Zone Event Listeners
    attachDropZoneListeners() {
        const dropZone = document.getElementById('imageDropZone');
        const imageInput = document.getElementById('imageInput');

        if (dropZone && imageInput) {
            // Remove existing listeners to avoid duplicates
            dropZone.removeEventListener('click', this.handleDropZoneClick);
            dropZone.removeEventListener('dragover', this.handleDragOver);
            dropZone.removeEventListener('dragleave', this.handleDragLeave);
            dropZone.removeEventListener('drop', this.handleDrop);
            imageInput.removeEventListener('change', this.handleFileInputChange);

            // Add new listeners
            dropZone.addEventListener('click', this.handleDropZoneClick.bind(this));
            dropZone.addEventListener('dragover', this.handleDragOver.bind(this));
            dropZone.addEventListener('dragleave', this.handleDragLeave.bind(this));
            dropZone.addEventListener('drop', this.handleDrop.bind(this));
            imageInput.addEventListener('change', this.handleFileInputChange.bind(this));
        }
    }

    handleDropZoneClick() {
        const imageInput = document.getElementById('imageInput');
        if (imageInput) {
            imageInput.click();
        }
    }

    handleFileInputChange(e) {
        const file = e.target.files[0];
        if (file) {
            this.handleImageFile(file);
        }
    }

    handleDragOver(e) {
        e.preventDefault();
        const dropZone = document.getElementById('imageDropZone');
        dropZone.classList.add('border-blue-400', 'bg-blue-50');
    }

    handleDragLeave(e) {
        e.preventDefault();
        const dropZone = document.getElementById('imageDropZone');
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
    }

    handleDrop(e) {
        e.preventDefault();
        const dropZone = document.getElementById('imageDropZone');
        dropZone.classList.remove('border-blue-400', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];
            if (file.type.startsWith('image/')) {
                this.handleImageFile(file);
            } else {
                alert('Please select an image file.');
            }
        }
    }

    // Modal Event Listeners
    attachModalEventListeners() {
        // Close modal when clicking outside
        document.addEventListener('click', (e) => {
            const modal = document.getElementById('bugReportModal');
            if (e.target === modal) {
                this.closeBugReportModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('bugReportModal');
                if (modal && !modal.classList.contains('hidden')) {
                    this.closeBugReportModal();
                }
            }
        });
    }

    // Form Submission
    async submitBugReport() {
        const form = document.getElementById('bugReportForm');
        const description = document.getElementById('bugDescription').value.trim();
        
        if (!description) {
            alert('Please provide a bug description.');
            return;
        }

        const submitBtn = document.querySelector('button[onclick="submitBugReport()"]');
        const originalText = submitBtn.innerHTML;
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Submitting...</span>';
        submitBtn.disabled = true;

        try {
            const formData = new FormData();
            formData.append('description', description);
            formData.append('severity', document.getElementById('bugSeverity').value);
            formData.append('browser_info', document.getElementById('browserInfo').value);
            
            if (this.selectedImage) {
                formData.append('screenshot', this.selectedImage);
            }

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (csrfToken) {
                formData.append('_token', csrfToken.getAttribute('content'));
            }

            const response = await fetch('/admin/bug-reports', {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                alert('Bug report submitted successfully! Thank you for helping us improve.');
                this.closeBugReportModal();
            } else {
                const errorData = await response.json();
                alert('Error submitting bug report: ' + (errorData.message || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error submitting bug report. Please try again.');
        } finally {
            // Reset button state
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    }

    // Screen Capture API Method - DISABLED to avoid browser permission dialogs
    async captureWithScreenCaptureAPI(ctx, width, height) {
        // This method is disabled to prevent browser permission dialogs
        throw new Error('Screen Capture API disabled to avoid permission dialogs');
    }

    // Canvas API Method - Draw page elements directly
    async captureWithCanvasAPI(ctx, width, height) {
        try {
            console.log('Using Canvas API to draw page elements...');
            
            // Get all visible elements
            const elements = document.querySelectorAll('*');
            const visibleElements = Array.from(elements).filter(el => {
                const style = window.getComputedStyle(el);
                return style.display !== 'none' && 
                       style.visibility !== 'hidden' && 
                       style.opacity !== '0' &&
                       el.offsetWidth > 0 && 
                       el.offsetHeight > 0;
            });
            
            // Draw each visible element
            visibleElements.forEach(element => {
                try {
                    const rect = element.getBoundingClientRect();
                    if (rect.width > 0 && rect.height > 0) {
                        // Draw element background
                        const bgColor = window.getComputedStyle(element).backgroundColor;
                        if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                            ctx.fillStyle = bgColor;
                            ctx.fillRect(rect.left, rect.top, rect.width, rect.height);
                        }
                        
                        // Draw text content
                        if (element.textContent && element.textContent.trim()) {
                            ctx.fillStyle = window.getComputedStyle(element).color || '#000000';
                            ctx.font = window.getComputedStyle(element).font || '12px Arial';
                            ctx.fillText(element.textContent.trim(), rect.left, rect.top + 12);
                        }
                    }
                } catch (elementError) {
                    console.warn('Error drawing element:', elementError);
                }
            });
            
            console.log('Canvas API capture completed');
        } catch (error) {
            console.error('Canvas API capture failed:', error);
            throw error;
        }
    }

    // DOM to Image Method
    async captureWithDOMToImage(ctx, width, height) {
        try {
            console.log('Using DOM to Image conversion...');
            
            // Create a temporary container with the current viewport
            const tempContainer = document.createElement('div');
            tempContainer.style.position = 'absolute';
            tempContainer.style.top = '0';
            tempContainer.style.left = '0';
            tempContainer.style.width = width + 'px';
            tempContainer.style.height = height + 'px';
            tempContainer.style.overflow = 'hidden';
            tempContainer.style.backgroundColor = '#ffffff';
            tempContainer.style.zIndex = '9999';
            
            // Clone the body and position it to show current viewport
            const bodyClone = document.body.cloneNode(true);
            bodyClone.style.position = 'absolute';
            bodyClone.style.top = (-window.scrollY) + 'px';
            bodyClone.style.left = (-window.scrollX) + 'px';
            bodyClone.style.width = document.body.scrollWidth + 'px';
            bodyClone.style.height = document.body.scrollHeight + 'px';
            
            tempContainer.appendChild(bodyClone);
            document.body.appendChild(tempContainer);
            
            // Use SVG foreignObject to capture the container
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('width', width);
            svg.setAttribute('height', height);
            
            const foreignObject = document.createElementNS('http://www.w3.org/2000/svg', 'foreignObject');
            foreignObject.setAttribute('width', '100%');
            foreignObject.setAttribute('height', '100%');
            foreignObject.appendChild(tempContainer.cloneNode(true));
            
            svg.appendChild(foreignObject);
            
            // Convert SVG to image
            const svgData = new XMLSerializer().serializeToString(svg);
            const img = new Image();
            img.src = 'data:image/svg+xml;base64,' + btoa(svgData);
            
            return new Promise((resolve, reject) => {
                img.onload = () => {
                    ctx.drawImage(img, 0, 0, width, height);
                    document.body.removeChild(tempContainer);
                    resolve();
                };
                img.onerror = () => {
                    document.body.removeChild(tempContainer);
                    reject(new Error('SVG to image conversion failed'));
                };
            });
        } catch (error) {
            console.error('DOM to Image conversion failed:', error);
            throw error;
        }
    }

    // SVG foreignObject Method
    async captureWithSVGForeignObject(ctx, width, height) {
        try {
            console.log('Using SVG foreignObject method...');
            
            // Create SVG with foreignObject
            const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svg.setAttribute('width', width);
            svg.setAttribute('height', height);
            svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
            
            const foreignObject = document.createElementNS('http://www.w3.org/2000/svg', 'foreignObject');
            foreignObject.setAttribute('width', '100%');
            foreignObject.setAttribute('height', '100%');
            
            // Clone the body and add to foreignObject
            const bodyClone = document.body.cloneNode(true);
            bodyClone.style.margin = '0';
            bodyClone.style.padding = '0';
            bodyClone.style.transform = `translate(${-window.scrollX}px, ${-window.scrollY}px)`;
            
            foreignObject.appendChild(bodyClone);
            svg.appendChild(foreignObject);
            
            // Convert to image
            const svgData = new XMLSerializer().serializeToString(svg);
            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const svgCtx = canvas.getContext('2d');
            
            const img = new Image();
            img.src = 'data:image/svg+xml;base64,' + btoa(svgData);
            
            return new Promise((resolve, reject) => {
                img.onload = () => {
                    svgCtx.drawImage(img, 0, 0, width, height);
                    ctx.drawImage(canvas, 0, 0);
                    resolve();
                };
                img.onerror = () => {
                    reject(new Error('SVG foreignObject conversion failed'));
                };
            });
        } catch (error) {
            console.error('SVG foreignObject capture failed:', error);
            throw error;
        }
    }

    // WebRTC Screen Capture Method - DISABLED to avoid browser permission dialogs
    async captureWithWebRTC(ctx, width, height) {
        // This method is disabled to prevent browser permission dialogs
        throw new Error('WebRTC screen capture disabled to avoid permission dialogs');
    }

    // CSS Paint API Method
    async captureWithCSSPaintAPI(ctx, width, height) {
        try {
            console.log('Using CSS Paint API...');
            
            // Check if CSS Paint API is supported
            if (!('paintWorklet' in CSS)) {
                throw new Error('CSS Paint API not supported');
            }
            
            // Create a custom paint worklet
            const paintWorklet = `
                class PageCapture {
                    static get inputProperties() {
                        return ['--capture-width', '--capture-height'];
                    }
                    
                    paint(ctx, size, properties) {
                        const width = properties.get('--capture-width');
                        const height = properties.get('--capture-height');
                        
                        // Draw page content
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, width, height);
                        
                        // Add some basic content representation
                        ctx.fillStyle = '#000000';
                        ctx.font = '16px Arial';
                        ctx.fillText('Page Content', 10, 30);
                    }
                }
                
                registerPaint('page-capture', PageCapture);
            `;
            
            // Create a blob URL for the worklet
            const blob = new Blob([paintWorklet], { type: 'application/javascript' });
            const workletURL = URL.createObjectURL(blob);
            
            // Register the paint worklet
            await CSS.paintWorklet.addModule(workletURL);
            
            // Create a temporary element with the paint worklet
            const tempElement = document.createElement('div');
            tempElement.style.width = width + 'px';
            tempElement.style.height = height + 'px';
            tempElement.style.background = 'paint(page-capture)';
            tempElement.style.setProperty('--capture-width', width);
            tempElement.style.setProperty('--capture-height', height);
            
            document.body.appendChild(tempElement);
            
            // Force a repaint
            tempElement.offsetHeight;
            
            // Clean up
            document.body.removeChild(tempElement);
            URL.revokeObjectURL(workletURL);
            
            console.log('CSS Paint API capture completed');
        } catch (error) {
            console.error('CSS Paint API capture failed:', error);
            throw error;
        }
    }

    // OffscreenCanvas Method
    async captureWithOffscreenCanvas(ctx, width, height) {
        try {
            console.log('Using OffscreenCanvas...');
            
            // Check if OffscreenCanvas is supported
            if (!window.OffscreenCanvas) {
                throw new Error('OffscreenCanvas not supported');
            }
            
            // Create an offscreen canvas
            const offscreenCanvas = new OffscreenCanvas(width, height);
            const offscreenCtx = offscreenCanvas.getContext('2d');
            
            // Draw page content to offscreen canvas
            offscreenCtx.fillStyle = '#ffffff';
            offscreenCtx.fillRect(0, 0, width, height);
            
            // Get all visible elements and draw them
            const elements = document.querySelectorAll('*');
            elements.forEach(element => {
                try {
                    const rect = element.getBoundingClientRect();
                    if (rect.width > 0 && rect.height > 0 && 
                        rect.top >= 0 && rect.left >= 0 && 
                        rect.top < height && rect.left < width) {
                        
                        // Draw element background
                        const bgColor = window.getComputedStyle(element).backgroundColor;
                        if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                            offscreenCtx.fillStyle = bgColor;
                            offscreenCtx.fillRect(rect.left, rect.top, rect.width, rect.height);
                        }
                        
                        // Draw text
                        if (element.textContent && element.textContent.trim()) {
                            offscreenCtx.fillStyle = window.getComputedStyle(element).color || '#000000';
                            offscreenCtx.font = window.getComputedStyle(element).font || '12px Arial';
                            offscreenCtx.fillText(element.textContent.trim(), rect.left, rect.top + 12);
                        }
                    }
                } catch (elementError) {
                    console.warn('Error drawing element:', elementError);
                }
            });
            
            // Transfer the offscreen canvas content to the main canvas
            const imageData = offscreenCtx.getImageData(0, 0, width, height);
            ctx.putImageData(imageData, 0, 0);
            
            console.log('OffscreenCanvas capture completed');
        } catch (error) {
            console.error('OffscreenCanvas capture failed:', error);
            throw error;
        }
    }

    // Intersection Observer Method
    async captureWithIntersectionObserver(ctx, width, height) {
        try {
            console.log('Using Intersection Observer capture...');
            
            // Create intersection observer to find visible elements
            const visibleElements = [];
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        visibleElements.push(entry.target);
                    }
                });
            }, {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            });
            
            // Observe all elements
            const allElements = document.querySelectorAll('*');
            allElements.forEach(element => {
                observer.observe(element);
            });
            
            // Wait a moment for intersection calculations
            await new Promise(resolve => setTimeout(resolve, 100));
            
            // Stop observing
            observer.disconnect();
            
            // Draw visible elements
            visibleElements.forEach(element => {
                try {
                    const rect = element.getBoundingClientRect();
                    if (rect.width > 0 && rect.height > 0) {
                        // Draw element
                        const bgColor = window.getComputedStyle(element).backgroundColor;
                        if (bgColor && bgColor !== 'rgba(0, 0, 0, 0)' && bgColor !== 'transparent') {
                            ctx.fillStyle = bgColor;
                            ctx.fillRect(rect.left, rect.top, rect.width, rect.height);
                        }
                        
                        // Draw text content
                        if (element.textContent && element.textContent.trim()) {
                            ctx.fillStyle = window.getComputedStyle(element).color || '#000000';
                            ctx.font = window.getComputedStyle(element).font || '12px Arial';
                            ctx.fillText(element.textContent.trim(), rect.left, rect.top + 12);
                        }
                    }
                } catch (elementError) {
                    console.warn('Error drawing visible element:', elementError);
                }
            });
            
            console.log('Intersection Observer capture completed');
        } catch (error) {
            console.error('Intersection Observer capture failed:', error);
            throw error;
        }
    }

    // Native Screenshot Capture - DISABLED to avoid browser permission dialogs
    async captureNativeScreenshot(ctx, width, height) {
        // This method is disabled to prevent browser permission dialogs
        throw new Error('Native screenshot capture disabled to avoid permission dialogs');
    }

    // Recreate Image Preview
    recreateImagePreview(base64Data) {
        try {
            const imagePreview = document.getElementById('imagePreview');
            if (imagePreview) {
                // Completely recreate the preview container
                imagePreview.innerHTML = `
                    <div class="relative w-full h-full bg-gray-50 rounded-lg border-2 border-dashed border-gray-200 overflow-hidden">
                        <div class="absolute inset-0 overflow-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100 screenshot-preview-container" style="padding: 0; margin: 0;">
                            <img id="previewImg" class="w-full h-auto block" alt="Screenshot preview" style="margin: 0; padding: 0; border: none; display: block; width: 100%; height: auto;">
                        </div>
                        <div class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm rounded-full p-1 shadow-md z-10">
                            <button type="button" onclick="removeImage(); event.stopPropagation();" class="text-red-600 hover:text-red-800 text-sm p-1 rounded-full hover:bg-red-50 transition-colors">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                        <div class="absolute bottom-2 left-2 bg-white/90 backdrop-blur-sm rounded-lg px-2 py-1 text-xs text-gray-600 shadow-md scroll-hint z-10">
                            <i class="fas fa-arrows-alt-v mr-1"></i>Scroll to view full image
                        </div>
                    </div>
                `;
                
                // Get the new image element
                const newPreviewImg = document.getElementById('previewImg');
                if (newPreviewImg) {
                    // Set the image source
                    newPreviewImg.src = base64Data;
                    
                    // Add scroll event listener to hide scroll hint
                    const scrollContainer = imagePreview.querySelector('.screenshot-preview-container');
                    const scrollHint = imagePreview.querySelector('.scroll-hint');
                    
                    if (scrollContainer && scrollHint) {
                        scrollContainer.addEventListener('scroll', () => {
                            scrollHint.style.opacity = '0';
                            setTimeout(() => {
                                scrollHint.style.display = 'none';
                            }, 300);
                        }, { once: true });
                    }
                    
                    // Apply all necessary styles for full-height display with no gaps
                    newPreviewImg.style.display = 'block';
                    newPreviewImg.style.visibility = 'visible';
                    newPreviewImg.style.width = '100%';
                    newPreviewImg.style.height = 'auto';
                    newPreviewImg.style.margin = '0';
                    newPreviewImg.style.padding = '0';
                    newPreviewImg.style.border = 'none';
                    newPreviewImg.style.outline = 'none';
                    newPreviewImg.style.boxShadow = 'none';
                    newPreviewImg.style.borderRadius = '0';
                    newPreviewImg.style.maxWidth = 'none';
                    newPreviewImg.style.maxHeight = 'none';
                    newPreviewImg.style.objectFit = 'contain';
                    newPreviewImg.style.objectPosition = 'top left';
                    newPreviewImg.style.verticalAlign = 'top';
                    newPreviewImg.style.backgroundColor = 'transparent';
                    
                    // Add event listeners
                    newPreviewImg.onload = () => {
                        console.log('Recreated image loaded successfully');
                        // Force apply styles after image loads
                        this.forceApplyImageStyles(newPreviewImg);
                    };
                    newPreviewImg.onerror = () => {
                        console.error('Recreated image failed to load');
                    };
                    
                    console.log('Image preview container recreated successfully');
                }
            }
        } catch (error) {
            console.error('Error recreating image preview:', error);
        }
    }

    // Force apply image styles to override any blocking styles
    forceApplyImageStyles(imgElement) {
        if (!imgElement) return;
        
        // Use setProperty with important flag to force override
        const styles = {
            'margin': '0',
            'padding': '0',
            'border': 'none',
            'outline': 'none',
            'box-shadow': 'none',
            'border-radius': '0',
            'display': 'block',
            'width': '100%',
            'height': 'auto',
            'max-width': 'none',
            'max-height': 'none',
            'min-width': '0',
            'min-height': '0',
            'object-fit': 'contain',
            'object-position': 'top left',
            'vertical-align': 'top',
            'line-height': '0',
            'font-size': '0',
            'background-color': 'transparent',
            'box-sizing': 'border-box'
        };
        
        // Apply styles with !important
        Object.entries(styles).forEach(([property, value]) => {
            imgElement.style.setProperty(property, value, 'important');
        });
        
        // Also set attributes to override any CSS
        imgElement.setAttribute('style', imgElement.getAttribute('style') + '; margin: 0 !important; padding: 0 !important; border: none !important;');
        
        console.log('Force applied image styles to override blocking styles');
    }

    // Image Element Cleanup
    cleanImageElement(imgElement) {
        try {
            // Remove all event listeners
            imgElement.onload = null;
            imgElement.onerror = null;
            
            // Clear src completely
            imgElement.src = '';
            imgElement.removeAttribute('src');
            
            // Reset all inline styles
            imgElement.style.cssText = '';
            
            // Reset classes to base state with new styling
            imgElement.className = 'w-full h-auto block';
            
            // Force a reflow to clear any cached data
            imgElement.offsetHeight;
            
            console.log('Image element cleaned successfully');
        } catch (error) {
            console.error('Error cleaning image element:', error);
        }
    }

    // Image Data Validation
    validateAndCleanBase64(base64Data) {
        try {
            // Check if it's a valid data URL
            if (!base64Data.startsWith('data:image/')) {
                throw new Error('Invalid data URL format');
            }
            
            // Extract the base64 part
            const base64Part = base64Data.split(',')[1];
            if (!base64Part) {
                throw new Error('No base64 data found');
            }
            
            // Check if base64 is valid
            const validBase64Regex = /^[A-Za-z0-9+/]*={0,2}$/;
            if (!validBase64Regex.test(base64Part)) {
                throw new Error('Invalid base64 characters');
            }
            
            // Check if base64 length is reasonable (not too short)
            if (base64Part.length < 100) {
                throw new Error('Base64 data too short');
            }
            
            console.log('Base64 data validation passed');
            return true;
        } catch (error) {
            console.error('Base64 validation failed:', error);
            return false;
        }
    }

    // Sound Effects
    playMacBookScreenshotSound() {
        try {
            // Create audio context for generating MacBook screenshot sound
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            
            // Create the characteristic MacBook screenshot sound (camera shutter + soft click)
            const oscillator1 = audioContext.createOscillator();
            const oscillator2 = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            // Connect nodes
            oscillator1.connect(gainNode);
            oscillator2.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            // First sound: Camera shutter (higher frequency, quick)
            oscillator1.frequency.setValueAtTime(1200, audioContext.currentTime);
            oscillator1.frequency.exponentialRampToValueAtTime(800, audioContext.currentTime + 0.08);
            
            // Second sound: Soft click (lower frequency, brief)
            oscillator2.frequency.setValueAtTime(400, audioContext.currentTime + 0.05);
            oscillator2.frequency.exponentialRampToValueAtTime(200, audioContext.currentTime + 0.12);
            
            // Volume envelope for MacBook-style sound
            gainNode.gain.setValueAtTime(0, audioContext.currentTime);
            gainNode.gain.linearRampToValueAtTime(0.4, audioContext.currentTime + 0.01); // Quick attack
            gainNode.gain.exponentialRampToValueAtTime(0.15, audioContext.currentTime + 0.08); // First decay
            gainNode.gain.linearRampToValueAtTime(0.25, audioContext.currentTime + 0.1); // Second peak
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2); // Final decay
            
            // Play the sounds
            oscillator1.start(audioContext.currentTime);
            oscillator1.stop(audioContext.currentTime + 0.15);
            
            oscillator2.start(audioContext.currentTime + 0.05);
            oscillator2.stop(audioContext.currentTime + 0.2);
            
        } catch (error) {
            console.log('Audio not supported or blocked by browser:', error);
            // Fallback: try to play a simple beep using Web Audio API
            this.playSimpleBeep();
        }
    }
    
    playSimpleBeep() {
        try {
            // Simple beep sound as fallback
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = 1000; // 1kHz frequency
            gainNode.gain.value = 0.1; // Low volume
            
            oscillator.start();
            oscillator.stop(audioContext.currentTime + 0.1);
        } catch (error) {
            console.log('Audio fallback failed:', error);
        }
    }

    // Notification System
    showNotification(message, type = 'info') {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;
        
        // Set colors based on type
        const colors = {
            success: 'bg-green-500 text-white',
            error: 'bg-red-500 text-white',
            warning: 'bg-yellow-500 text-white',
            info: 'bg-blue-500 text-white'
        };
        
        notification.className += ` ${colors[type] || colors.info}`;
        notification.textContent = message;
        
        // Add to page
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
        }, 100);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.classList.add('translate-x-full');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 3000);
    }
}

// Initialize Bug Report when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.bugReport = new BugReport();
});

// Global functions for HTML onclick handlers
function openBugReportModal() {
    window.bugReport.openBugReportModal();
}

function closeBugReportModal() {
    window.bugReport.closeBugReportModal();
}

function initiateScreenshotCapture() {
    window.bugReport.initiateScreenshotCapture();
}

function cancelScreenshotCapture() {
    window.bugReport.cancelScreenshotCapture();
}

function captureScreenshotFromFloating() {
    window.bugReport.captureScreenshotFromFloating();
}

function removeImage() {
    window.bugReport.removeImage();
}

function submitBugReport() {
    window.bugReport.submitBugReport();
}
