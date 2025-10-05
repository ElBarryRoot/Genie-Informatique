// Etudiants

document.getElementById('openModalLink').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal').style.display = 'flex'; // Ouvre le modal
});

// Enseignats
document.getElementById('Enseignant').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-Ensei').style.display = 'flex'; // Ouvre le modal
});

// Emplois
document.getElementById('Emplois').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-Emplois').style.display = 'flex'; // Ouvre le modal
});

// Notes
document.getElementById('Notes').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-Notes').style.display = 'flex'; // Ouvre le modal
});

// Matières
document.getElementById('Matieres').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-Matieres').style.display = 'flex'; // Ouvre le modal
});


// Parametres
document.getElementById('Parametres').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-param').style.display = 'flex'; // Ouvre le modal
    document.querySelector('Fermer-param').style.display = 'none';
});

// compte admin
document.getElementById('Admin').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-admin').style.display = 'flex'; // Ouvre le modal
});

// Aides
document.getElementById('Aides').addEventListener('click', function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien
    document.getElementById('modal-aide').style.display = 'flex'; // Ouvre le modal
    // document.querySelector('Fermer').style.display = 'none';
});

// pour le responsive(navbar)
// le mode mobile avec les trois bars
const menu = document.querySelector(".container .menu")
const navlinks = document.querySelector(".nav")

menu.addEventListener("click",()=>{
    navlinks.classList.toggle('mobile-menu');
    
})
