(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  document.querySelectorAll('.helpful-btn').forEach((button) => {
    button.addEventListener('click', async () => {
      const url = button.getAttribute('data-helpful-url');
      const vote = button.getAttribute('data-vote');
      const container = button.parentElement;
      if (!url || !container) return;

      try {
        const response = await fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrf,
          },
          body: JSON.stringify({ vote }),
        });

        if (!response.ok) return;
        const data = await response.json();
        container.querySelectorAll('.helpful-btn').forEach((btn) => {
          const label = btn.querySelector('.helpful-label');
          if (!label) return;
          label.textContent = btn.dataset.vote === 'yes'
            ? `Ya (${data.helpful_yes})`
            : `Tidak (${data.helpful_no})`;
          btn.classList.toggle('border-accent', btn.dataset.vote === data.vote);
          btn.classList.toggle('text-accent', btn.dataset.vote === data.vote);
        });
      } catch (error) {
        console.error('Gagal mengirim umpan balik:', error);
      }
    });
  });

  document.querySelectorAll('.copy-link-btn').forEach((button) => {
    button.addEventListener('click', async () => {
      const relative = button.getAttribute('data-copy-link') || '';
      const fullUrl = new URL(relative, window.location.origin).toString();
      try {
        await navigator.clipboard.writeText(fullUrl);
      } catch (error) {
        const input = document.createElement('input');
        input.value = fullUrl;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        input.remove();
      }
      const icon = button.querySelector('.material-symbols-outlined');
      if (icon) {
        const original = icon.textContent;
        icon.textContent = 'check';
        setTimeout(() => { icon.textContent = original; }, 1600);
      }
    });
  });
})();
