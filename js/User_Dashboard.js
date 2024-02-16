    const inprogress_card = document.getElementById('inprogress_card')
    const complete_card = document.getElementById('complete_card')
    const incomplete_card = document.getElementById('incomplete_card')

    // Redirect to the chore management page when any of the cards are clicked
    inprogress_card.addEventListener('click', ()=> {
        window.location.href = '../view/User_Chores.php';
    }
    );

    complete_card.addEventListener('click', ()=> {
        window.location.href = '../view/User_Chores.php';
    }
    );

    incomplete_card.addEventListener('click', ()=> {
        window.location.href = '../view/User_Chores.php';
    }
    );