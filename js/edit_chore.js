function openPopup()
{
   popup.classList.add("open-popup");
}

function closePopup()
{
    popup.classList.remove("open-popup");
}

function validateForm()
{
    let chore = document.forms['submit']['chore'].value;
    if (chore == "")
    {
        alert("Chore must be filled")
        event.preventDefault();
    } else if (!/^[a-zA-Z]+(['\- ][a-zA-Z]+)?$/.test(chore))
    {
        alert("Please enter a valid chore name")
        event.preventDefault();
    }
}