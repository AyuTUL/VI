const authForm = document.querySelector('#auth-form');
if (authForm) {
  let role = 'citizen', registering = false;
  const title = document.querySelector('#auth-title'), copy = document.querySelector('#auth-copy');
  const nameField = document.querySelector('#name-field'), registerToggle = document.querySelector('#register-toggle');
  const sync = () => {
    document.querySelectorAll('[data-auth-mode]').forEach(button => button.setAttribute('aria-pressed', button.dataset.authMode === role));
    nameField.hidden = !registering;
    authForm.querySelector('[type=submit]').textContent = registering ? 'Create account' : 'Sign in';
    registerToggle.textContent = registering ? 'Back to sign in' : `Create ${role} account`;
    title.textContent = role === 'admin' ? registering ? 'Create admin account' : 'Administrator sign in' : registering ? 'Create citizen account' : 'Welcome back';
    copy.textContent = role === 'admin' ? 'Use an admin account to view tax reports.' : 'Sign in to continue to your tax workspace.';
    authForm.elements.password.autocomplete = registering ? 'new-password' : 'current-password';
  };
  document.querySelectorAll('[data-auth-mode]').forEach(button => button.addEventListener('click', () => {
    role = button.dataset.authMode; registering = false; sync();
  }));
  registerToggle.addEventListener('click', () => { registering = !registering; sync(); });
  authForm.addEventListener('submit', async event => {
    event.preventDefault();
    const status = document.querySelector('#auth-status'); status.textContent = 'Please wait…';
    try {
      const response = await fetch('php/auth.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: registering ? 'register' : 'login', role, name: authForm.elements.name.value,
          email: authForm.elements.email.value, password: authForm.elements.password.value
        })
      });
      const result = await response.json();
      if (!response.ok) throw new Error(result.error || 'Sign in failed.');
      location.reload();
    } catch (error) { status.textContent = error.message; }
  });
  document.querySelector('#sign-out')?.addEventListener('click', async () => {
    await fetch('php/auth.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'logout' }) });
    location.reload();
  });
  sync();
}
