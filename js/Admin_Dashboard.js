const all_chores_card = document.getElementById('all_chores_card')
const inprogress_card = document.getElementById('inprogress_card')
const complete_card = document.getElementById('complete_card')
const incomplete_card = document.getElementById('incomplete_card')

// Redirect to the admin's chore page when any of the cards are clicked

all_chores_card.addEventListener('click', ()=> {
    window.location.href = '../admin/manage_chores.php';
}
);

inprogress_card.addEventListener('click', ()=> {
    window.location.href = '../admin/manage_chores.php';
}
);

complete_card.addEventListener('click', ()=> {
    window.location.href = '../admin/manage_chores.php';
}
);

incomplete_card.addEventListener('click', ()=> {
    window.location.href = '../admin/manage_chores.php';
}
);