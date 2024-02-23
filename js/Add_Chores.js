const add = document.getElementById('add');
const submit = document.getElementById('submit');
const add_form_content = document.getElementById('add_form_content');
const popup = document.getElementById('popup');

// displays form when add button is clicked
add.addEventListener('click', ()=>
{
    add_form_content.style.visibility = 'visible';
})

// hides form when submit button is clicked

submit.addEventListener('click', ()=>
{
    if (validateForm())
    {
        add_form_content.style.visibility = 'hidden';  
    }
})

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
