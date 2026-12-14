document.querySelector('#contactForm').addEventListener('submit',async function(event) {
 event.preventDefault();
 const payload = {};
 const fields = ['first_name', 'last_name', 'address', 'city', 'state', 'zip_code', 'phone', 'email'];
 fields.forEach(function(name) {
  payload[name] = document.querySelector('#'+name).value.trim();
  document.querySelector('#error_'+name).textContent = '';
  document.querySelector('#'+name).classList.remove('is-invalid');
 });
 const message = document.querySelector('#acknowledgment');
 try {
  const response = await fetch('controllers/addContact.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});
  const data = await response.json();
  message.textContent = data.message;
  message.className = data.error ? 'text-danger' : 'text-success';
  if (data.error) {
   for (const name in data.errors) {
    document.querySelector('#error_'+name).textContent = data.errors[name];
    document.querySelector('#'+name).classList.add('is-invalid');
   }
  } else { document.querySelector('#contactForm').reset(); }
 } catch(error) { message.textContent = 'Could not save information.'; message.className = 'text-danger'; }
});
