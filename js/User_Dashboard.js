    const all_chores_card = document.getElementById('all_chores_card')
    const inprogress_chores_card = document.getElementById('inprogress_chores_card')
    const incomplete_chores_card = document.getElementById('incomplete_chores_card')
    const complete_chores_card = document.getElementById('complete_chores_card')

    // Redirect to the chore management page when any of the cards are clicked
    all_chores_card.addEventListener('click', ()=> {
        window.location.href = '../view/user_manage_chores_view.php';
    }
    );

    inprogress_chores_card.addEventListener('click', ()=> {
        window.location.href = '../view/user_manage_chores_view.php';
    }
    );


    incomplete_chores_card.addEventListener('click', ()=> {
        window.location.href = '../view/user_manage_chores_view.php';
    }
    );
    
    complete_chores_card.addEventListener('click', ()=> {
        window.location.href = '../view/user_manage_chores_view.php';
    }
    );