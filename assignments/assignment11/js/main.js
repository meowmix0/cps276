"use strict";

let names = {};

names.init = function(){
	document.getElementById('addName').addEventListener('click', names.addName);
	document.getElementById('clearNames').addEventListener('click', names.clearNames);
	names.displayNames();
};

names.parseJson = async function(response){
	const raw = await response.text();
	console.log("PHP response:", raw);
	return JSON.parse(raw);
};

names.clearNames = async function(){
	document.getElementById('msg').innerHTML = "";
	try {
		const response = await fetch('php/clearNames.php');
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
			names.displayNames();
		} else {
			document.getElementById('msg').innerHTML = json.msg;
			document.getElementById('flname').value = "";
			names.displayNames();
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.addName = async function(){
	let data = {};
	document.getElementById('displayNames').innerHTML = "";
	document.getElementById('msg').innerHTML = "";
	if(document.getElementById('flname').value === ""){
		document.getElementById('msg').innerHTML = "You must enter a name";
		return;
	}

	data.name = document.getElementById('flname').value;
	data = JSON.stringify(data);

	try {
		const response = await fetch('php/addName.php', {
			method: 'POST',
			headers: {
				'Content-Type': 'application/json'
			},
			body: data
		});
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
			names.displayNames();
		} else {
			document.getElementById('msg').innerHTML = json.msg;
			document.getElementById('flname').value = "";
			names.displayNames();
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.displayNames = async function(){
	document.getElementById('msg').innerHTML = "";
	try {
		const response = await fetch('php/displayNames.php');
		const json = await names.parseJson(response);
		if(json.masterstatus === 'error'){
			document.getElementById('msg').innerHTML = json.msg;
		} else {
			document.getElementById('displayNames').innerHTML = json.names;
			document.getElementById('flname').value = "";
		}
	} catch (error) {
		console.error('Error:', error);
	}
};

names.init();

/*
1. When the user adds a name, what does JavaScript send, what does PHP read, and what must PHP send back?
When a user adds a name javascipt will send a JSON object with the PHP name, then PHP iwll read the object and send it back with a masterstatus and a message.

2. Why should every PHP reply use the same JSON shape (success vs error)?
Every PHP reply should use the same JSON shape so that javascript can easily parse the response and check whether it's a success or an error. This  allows for better error handling and user feedback.

3. Why is $_POST empty when JavaScript sends JSON, and what do you use instead (php://input)?
Post is empty when javascript sends JSON because the data is sent is encoded in the body of the request. Instead of using $_POST, you can use php://input to read the raw data from the request body and then decode it as JSON.

4. After a successful add or clear, why fetch the name list again instead of only changing the page in JavaScript?
fetching the list again shows the databases current content and ensures the page is in sync with the database. If you only change the page in javascript then the page may not reflect the actual data in the database.

5. Why do names live in PHP and MySQL, not only in JavaScript?
PHP and mysql store name data so that it can be persisted across sessions and shared with other users. If the data only stayed in javascript then it would be lost when the page is reloaded vecause javascript is client side and does not persist data.
*/