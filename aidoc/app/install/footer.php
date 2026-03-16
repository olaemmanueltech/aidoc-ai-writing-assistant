</body>
</html>
<script>
    function confirmPassword() {
        if (document.getElementById("confirm_password").value != document.getElementById("password").value) {
            document.getElementById("complete").disabled = 'true';
        } else if (document.getElementById("confirm_password").value == document.getElementById("password").value) {
            document.getElementById("complete").disabled = '';
        }
    }
</script>