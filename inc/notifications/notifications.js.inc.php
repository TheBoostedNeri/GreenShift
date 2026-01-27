<script>
    function dismissNotification(type, elementId) {
        const el = document.getElementById(elementId);
        if (el) el.style.display = 'none';

        const data = new FormData();
        data.append('type', type);

        fetch('php/dismissNotification.php', {
            method: 'POST',
            credentials: 'same-origin',
            body: data
        });
    }
</script>