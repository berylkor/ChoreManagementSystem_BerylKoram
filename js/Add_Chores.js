const add = document.getElementById('add');
const submit = document.getElementById('submit');
const add_form_content = document.getElementById('add_form_content');
const popup = document.getElementById('popup');

// displays form when add button is clicked
add.addEventListener('click', ()=>
{
    add_form_content.style.display = 'block';
})

// hides form when submit button is clicked

// submit.addEventListener('click', ()=>
// {
//     add_form_content.style.display = 'none';  
// })

function openPopup()
{
   popup.classList.add("open-popup");
}

function closePopup()
{
    popup.classList.remove("open-popup");
}
