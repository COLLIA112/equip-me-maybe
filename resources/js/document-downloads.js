for (const link of document.querySelectorAll('[data-document-download]')) {
    link.addEventListener('click', async (event) => {
        const card = link.closest('.ui-card');
        const button = card?.querySelector('[data-document-acknowledge]');
        const status = card?.querySelector('[data-document-download-status]');

        if (!button || !status) return;

        event.preventDefault();
        status.textContent = 'Downloading document…';

        try {
            const response = await fetch(link.href, {
                credentials: 'same-origin',
            });
            const contentType = response.headers.get('content-type')?.split(';')[0];

            if (!response.ok || contentType !== 'application/pdf') {
                throw new Error('The PDF could not be downloaded.');
            }

            const blob = await response.blob();
            const downloadUrl = URL.createObjectURL(blob);
            const download = document.createElement('a');
            download.href = downloadUrl;
            download.download = link.dataset.filename || 'document.pdf';
            download.click();
            setTimeout(() => URL.revokeObjectURL(downloadUrl), 1000);

            button.disabled = false;
            status.textContent = 'Download complete. You can now acknowledge this document.';
        } catch {
            status.textContent = 'Download failed. Try again, or download the document and refresh this checklist.';
        }
    });
}
