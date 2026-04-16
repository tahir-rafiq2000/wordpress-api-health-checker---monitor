document.addEventListener('DOMContentLoaded', function() {
    const table = document.querySelector('#ahc-endpoints-table tbody');
    if (!table) return;

    table.addEventListener('click', function(e) {
        if (e.target.classList.contains('ahc-remove-row')) {
            e.target.closest('tr').remove();
        }
        if (e.target.classList.contains('ahc-add-row')) {
            const count = table.querySelectorAll('tr:not(.ahc-placeholder-row)').length;
            const row = e.target.closest('tr');
            const nameInput = row.querySelector('input[name="ahc_endpoints[new][name]"]');
            const urlInput = row.querySelector('input[name="ahc_endpoints[new][url]"]');
            
            const name = nameInput.value;
            const url = urlInput.value;
            
            if (!name || !url) {
                alert('Please enter both name and URL.');
                return;
            }

            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td><input type="text" name="ahc_endpoints[${count}][name]" value="${name}" /></td>
                <td><input type="url" name="ahc_endpoints[${count}][url]" value="${url}" class="regular-text" /></td>
                <td><button type="button" class="button ahc-remove-row">Remove</button></td>
            `;
            table.insertBefore(newRow, row);
            
            nameInput.value = '';
            urlInput.value = '';
        }
    });
});
