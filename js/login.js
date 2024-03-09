const submit = document.getElementById('submit')
    
    // Direct to the Dashboard page when submit button is clicked
    submit.addEventListener('click',()=> {
        window.location.href = "../view/user_dashboard_view.php" 
    })

function validateForm()
{
    let email = document.forms['login']['email'].value;
    if (email == "")
    {
        alert("Email must be filled")
        event.preventDefault();
    } else if (!/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email))
    {
        alert("Email is invalid")
        event.preventDefault();
    }

    let password = document.forms['login']['password'].value;
    if (password == "")
    {
        alert("Password must be filled")
        event.preventDefault();
    }else if (!/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}$/.test(password))
    {
        alert("Password is invalid")
        event.preventDefault();
    }
}