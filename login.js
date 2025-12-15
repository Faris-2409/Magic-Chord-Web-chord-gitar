async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value;

    if (!email || !password) {
        alert("Silakan isi semua kolom");
        return;
    }

    const response = await fetch('login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ email, password })
    });

    const result = await response.json();

    if (result.success) {
        alert(`Selamat datang, ${result.username}!`);
        window.location.href = "beranda.php";
    } else {
        alert(result.message);
    }
}
