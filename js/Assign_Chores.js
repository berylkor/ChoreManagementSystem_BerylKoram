    const assign = document.getElementById('assign');
    const submit = document.getElementById('submit');
    const assign_form_content = document.getElementById('assign_form_content');
    
    // displays the assign chores form when assign button is clicked
    assign.addEventListener('click', ()=>
    {
        assign_form_content.style.display = 'block';
    })

    // hides the assign chores form when submit button is clicked
    // submit.addEventListener('click', ()=>
    // {
    //     assign_form_content.style.display = 'none';
    // })

    function openPopup()
    {
    popup.classList.add("open-popup");
    }

    function closePopup()
    {
        popup.classList.remove("open-popup");
    }
