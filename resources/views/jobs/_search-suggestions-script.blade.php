<script>
(() => {
    document.querySelectorAll('[data-job-suggestion-list]').forEach((input) => {
        const list = document.getElementById(input.dataset.jobSuggestionList);
        let timer;
        let controller;

        input.addEventListener('input', () => {
            clearTimeout(timer);
            controller?.abort();

            const term = input.value.trim();
            if (term.length < 2) {
                list.replaceChildren();
                return;
            }

            timer = setTimeout(async () => {
                controller = new AbortController();
                try {
                    const url = new URL(input.dataset.suggestionsUrl, window.location.origin);
                    url.searchParams.set('q', term);
                    const response = await fetch(url, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });
                    if (!response.ok) {
                        throw new Error(`Suggestion request failed: ${response.status}`);
                    }

                    const data = await response.json();
                    list.replaceChildren(...data.suggestions.map((suggestion) => {
                        const option = document.createElement('option');
                        option.value = suggestion.value;
                        option.label = `${suggestion.value} — ${suggestion.type}`;
                        return option;
                    }));
                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Unable to load job search suggestions.', error);
                    }
                }
            }, 200);
        });
    });
})();
</script>
