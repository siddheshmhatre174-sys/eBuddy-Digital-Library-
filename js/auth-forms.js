document.addEventListener('DOMContentLoaded', () => {
  const tabs = [...document.querySelectorAll('.auth-tab')];
  const panels = [...document.querySelectorAll('.auth-panel')];
  function showPanel(id) {
    panels.forEach(panel => panel.hidden = panel.id !== id);
    tabs.forEach(tab => tab.classList.toggle('active', tab.dataset.panel === id));
  }
  tabs.forEach(tab => tab.addEventListener('click', () => showPanel(tab.dataset.panel)));
  document.querySelectorAll('[data-switch]').forEach(button => button.addEventListener('click', () => showPanel(button.dataset.switch)));
  if (new URLSearchParams(location.search).get('mode') === 'signup') showPanel('signup-panel');
});
