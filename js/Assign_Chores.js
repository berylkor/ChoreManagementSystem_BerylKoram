    const assign = document.getElementById('assign');
    const submit = document.getElementById('submit');
    const assign_form_content = document.getElementById('assign_form_content');
    
    // displays the assign chores form when assign button is clicked
    assign.addEventListener('click', ()=>
    {
        assign_form_content.style.visibility = 'visible';
    })

    submit.addEventListener('click', ()=>
    {
        if (validateForm())
        {
            assign_form_content.style.visibility = 'hidden';  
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
        let ddate = document.forms['submit']['date'].value;
        if (ddate == "")
        {
            alert("Due Date must be filled");
            event.preventDefault();
        }
        else if (!Date(ddate))
        {
            alert("Enter a valid date")
            event.preventDefault();
        }
    }
