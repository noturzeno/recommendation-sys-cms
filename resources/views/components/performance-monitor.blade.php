{{-- Performance Monitor Component --}}
@if(config('app.debug'))
<div id="performance-monitor" class="fixed bottom-4 right-4 bg-black bg-opacity-75 text-white p-3 rounded-lg text-xs font-mono z-50" style="display: none;">
    <div class="mb-2">
        <strong>Performance Monitor</strong>
    </div>
    <div id="perf-metrics">
        <div>Load Time: <span id="load-time">-</span>ms</div>
        <div>DOM Ready: <span id="dom-ready">-</span>ms</div>
        <div>First Paint: <span id="first-paint">-</span>ms</div>
        <div>Resources: <span id="resource-count">-</span></div>
    </div>
    <button onclick="this.parentElement.style.display='none'" class="mt-2 text-red-400 hover:text-red-300">×</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show performance monitor in debug mode
    const monitor = document.getElementById('performance-monitor');
    if (monitor) {
        monitor.style.display = 'block';
        
        // Get performance metrics
        const navigation = performance.getEntriesByType('navigation')[0];
        const paint = performance.getEntriesByType('paint');
        
        if (navigation) {
            document.getElementById('load-time').textContent = Math.round(navigation.loadEventEnd - navigation.loadEventStart);
            document.getElementById('dom-ready').textContent = Math.round(navigation.domContentLoadedEventEnd - navigation.domContentLoadedEventStart);
        }
        
        if (paint.length > 0) {
            const firstPaint = paint.find(entry => entry.name === 'first-paint');
            if (firstPaint) {
                document.getElementById('first-paint').textContent = Math.round(firstPaint.startTime);
            }
        }
        
        // Count resources
        const resources = performance.getEntriesByType('resource');
        document.getElementById('resource-count').textContent = resources.length;
    }
});
</script>
@endif
