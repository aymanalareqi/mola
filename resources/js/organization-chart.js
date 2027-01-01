const normalize = text => text.normalize('NFKD').replace(/[\p{M}ـ]/gu, '').toLowerCase().trim();

for (const chart of document.querySelectorAll('[data-org-chart]')) {
    const tools = chart.querySelector('[data-tools]');
    if (!tools) continue;
    tools.hidden = false;
    const input = tools.querySelector('input');
    const offices = [...chart.querySelectorAll('[data-office]')];
    const details = [...chart.querySelectorAll('details')];
    const branches = [...chart.querySelectorAll('[data-branch]')];
    const names = [...chart.querySelectorAll('[data-name]')];
    const status = chart.querySelector('[role=status]');
    const head = chart.querySelector('p[data-name]');
    const setOffice = (button, open) => {
        button.setAttribute('aria-expanded', String(open));
        button.closest('li').querySelector('[data-sectors]').hidden = !open;
    };
    offices.forEach(button => button.addEventListener('click', () =>
        setOffice(button, button.getAttribute('aria-expanded') !== 'true')));
    if (chart.clientWidth < 540 || details.length > 10) {
        details.forEach(node => node.open = false);
    }
    if (offices.length > 3) offices.slice(1).forEach(button => setOffice(button, false));

    let previous;
    function filter() {
        const query = normalize(input.value);
        chart.toggleAttribute('data-filtered', !!query);
        branches.forEach(node => node.hidden = !!query);
        status.hidden = true;
        if (head) head.hidden = false;
        names.forEach(node => node.removeAttribute('data-match'));
        if (!query) {
            previous?.forEach(restore => restore());
            previous = null;
            return;
        }
        previous ??= [
            ...details.map(node => {
                const open = node.open;
                return () => node.open = open;
            }),
            ...offices.map(button => {
                const open = button.getAttribute('aria-expanded') === 'true';
                return () => setOffice(button, open);
            }),
        ];
        const hits = names.filter(node => normalize(node.textContent).includes(query));
        status.hidden = hits.length > 0;
        if (head) head.hidden = !hits.length;
        for (const hit of hits) {
            hit.setAttribute('data-match', '');
            const branch = hit.closest('[data-branch]') ?? chart;
            branch.querySelectorAll('[data-branch]').forEach(node => node.hidden = false);
            for (let node = branch; node !== chart; node = node.parentElement) {
                if (node.matches('[data-branch]')) node.hidden = false;
            }
        }
        offices.forEach(button => setOffice(button, true));
        details.forEach(node => node.open = true);
    }
    input.addEventListener('input', filter);
    tools.querySelectorAll('button').forEach(button => button.addEventListener('click', () => {
        const open = button.dataset.action === 'expand';
        offices.forEach(item => setOffice(item, open));
        details.forEach(item => item.open = open);
    }));
}
