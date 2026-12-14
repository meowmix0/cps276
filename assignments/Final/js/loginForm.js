document.querySelector('#loginForm').addEventListener('submit', async function(event) {
 event.preventDefault();
 try {
  const response = await fetch('controllers/loginProc.php', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({email:document.querySelector('#email').value.trim(),password:document.querySelector('#password').value})});
  const data = await response.json();
  if (data.error) { document.querySelector('#error').textContent = data.message; }
  else { window.location.href = 'index.php?page=welcome'; }
 } catch(error) { document.querySelector('#error').textContent = 'Could not log in.'; }
});
