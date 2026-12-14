const fields = ['first_name', 'last_name', 'email', 'status'];
const tbody = document.querySelector('#recordsBody');
const message = document.querySelector('#listMessage');
async function loadRecords(keepMessage) {
 try {
  const response = await fetch('controllers/listAdmins.php');
  const data = await response.json();
  if (data.error) { message.textContent = data.message; return; }
  tbody.innerHTML = '';
  document.querySelector('#recordsPanel').classList.toggle('d-none',data.records.length === 0);
  if (data.records.length === 0) { message.textContent = 'There are no records to display'; return; }
  if (!keepMessage) { message.textContent = ''; }
  data.records.forEach(function(record) {
   const tr = document.createElement('tr');
   tr.dataset.id = record.id;
   fields.forEach(function(name) {
    const td = document.createElement('td');
    const input = document.createElement('input');
    input.type = 'text';
    input.name = name;
    input.className = 'form-control';
    input.value = record[name];
    td.append(input);
    tr.append(td);
   });
   ['Update','Delete'].forEach(function(action) {
    const td = document.createElement('td');
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = action;
    button.className = action === 'Update' ? 'btn btn-primary' : 'btn btn-danger';
    button.addEventListener('click',function() { changeRecord(tr,action); });
    td.append(button);
    tr.append(td);
   });
   tbody.append(tr);
  });
 } catch(error) { message.textContent = 'Could not load records.'; }
}
async function changeRecord(tr,action) {
 const payload = {id:tr.dataset.id};
 if (action === 'Update') {
  fields.forEach(function(name) {
   const input = tr.querySelector('[name="'+name+'"]');
   payload[name] = input.value.trim();
   input.classList.remove('is-invalid');
  });
 }
 try {
  const response = await fetch('controllers/'+action.toLowerCase()+'Admin.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)});
  const data = await response.json();
  message.textContent = data.message;
  message.className = data.error ? 'text-danger' : 'text-success';
  if (data.error) {
   if (data.errors) { for (const name in data.errors) { tr.querySelector('[name="'+name+'"]').classList.add('is-invalid'); } }
   return;
  }
  await loadRecords(true);
 } catch(error) { message.textContent = 'Could not save changes.'; message.className = 'text-danger'; }
}
loadRecords(false);
