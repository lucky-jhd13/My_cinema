

const API_BASE_URL = "http://localhost:8888/my-cinema/backend/index.php";

document.addEventListener('DOMContentLoaded', () => {
    fetchMovies();
    fetchRooms();
    fetchScreenings();
    loadSelectOptions(); 
});

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.style.borderLeftColor = type === 'error' ? '#e74c3c' : '#2ecc71';
    toast.innerText = message;

    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('hide');

        setTimeout(() => toast.remove(), 500);
    }, 3000);
}


function loadSelectOptions() {
    fetch(`${API_BASE_URL}?action=list_movies`)
        .then(res => res.json())
        .then(movies => {
            const select = document.getElementById('screening-movie-select');
            if(select) {
                select.innerHTML = '<option value="">Choisir un film...</option>';
                movies.forEach(m => select.innerHTML += `<option value="${m.id}">${m.title}</option>`);
            }
        });

    fetch(`${API_BASE_URL}?action=list_rooms`)
        .then(res => res.json())
        .then(rooms => {
            const select = document.getElementById('screening-room-select');
            if(select) {
                select.innerHTML = '<option value="">Choisir une salle...</option>';
                rooms.forEach(r => select.innerHTML += `<option value="${r.id}">${r.name} (${r.type})</option>`);
            }
        });
}


function fetchMovies() {
    fetch(`${API_BASE_URL}?action=list_movies&t=${Date.now()}`)
        .then(res => res.json())
        .then(displayMovies);
}

function displayMovies(movies) {
    const container = document.getElementById('movies-container');
