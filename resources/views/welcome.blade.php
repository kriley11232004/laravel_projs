<form id="profileForm">
    <label>First Name:</label>
    <input type="text" id="first_name" name="first_name" required><br><br>

    <label>Last Name:</label>
    <input type="text" id="last_name" name="last_name" required><br><br>

    <button type="submit">Save Profile</button>
</form>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let firstName = document.getElementById('first_name').value;
    let lastName = document.getElementById('last_name').value;

    fetch('/profiles', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            first_name: firstName,
            last_name: lastName
        })
    }).then(res => res.json())
      .then(data => {
        alert(data.message);
        console.log(data);
      });
});
</script>
