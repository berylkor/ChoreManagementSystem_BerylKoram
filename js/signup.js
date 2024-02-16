// const register = document.getElementById('register');
//     const role = document.getElementById('role');
//     register.addEventListener('click', () => {
//     const selectedRole = role.value;

//     // determine wehether a user should be directed to the user or admin pages
//     if (selectedRole === "1" || selectedRole === "2") {
//         window.location.href = "Admin_Dashboard.php";
//     } else if (selectedRole === "3" || selectedRole === "4") {
//         window.location.href = "User_Dashboard.php";
//     } else {
//     }

// });

function validateForm()
{
    let fname = document.forms["Register"]["fname"].value;
    if (fname == "")
    {
        alert("First Name must be filled")
        event.preventDefault();
    } else if (!/^[a-zA-Z]+([' -][a-zA-Z]+)?$/.test(fname))
    {
        alert("Please enter a valid first name")
        event.preventDefault();
    }

    let lname = document.forms["Register"]["lname"].value;
    if (lname == "")
    {
        alert("Last Name must be filled")
        event.preventDefault();
    } else if (!/^[a-zA-Z]+([ '-][a-zA-Z]+)*/.test(lname))
    {
        alert("Please enter a valid last name")
        event.preventDefault();
    }

    let email = document.forms["Register"]["email"].value;
    if (email == "")
    {
        alert("Email must be filled")
        event.preventDefault();
    } else if (!/^[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$/.test(email))
    {
        alert("Please enter a valid email address")
        event.preventDefault();
    }

    let dob = document.forms["Register"]["birthday"].value;
    if (dob == "")
    {
        alert("Birthday must be filled")
        event.preventDefault();
    } else if (!Date(dob))
    {
        alert("Enter a valid date")
        event.preventDefault();
    }

    let pnumber = document.forms["Register"]["pnumber"].value;
    if (pnumber == "")
    {
        alert("Phone Number must be filled")
        event.preventDefault();
    } else if (!/[0-9]{10}/.test(pnumber))
    {
        alert("Please enter a valid phone number")
        event.preventDefault();
    }

    let password = document.forms["Register"]["password"].value;
    if (password == "")
    {
        alert("Please enter a password")
        event.preventDefault();
    } else if (!/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/.test(password))
    {
        alert("Please enter a valid password")
        event.preventDefault();
    }

    let spassword = document.forms["Register"]["spassword"].value;
    if (!/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/.test(spassword))
    {
        alert("Please enter a valid password")
        event.preventDefault();
    } else if (password !== spassword)
    {
        alert("Password does not match")
        event.preventDefault();
    }
}