function trackEvent(action, productId = null, page = null, extraInfo = null) {
    fetch('track_event.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: action,
            product_id: productId,
            page: page,
            extra_info: extraInfo
        })
    }).catch(err => console.error("Tracking failed:", err));
}
