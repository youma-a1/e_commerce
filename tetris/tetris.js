// Récupère l'élément canvas et son contexte de dessin 2D
const canvas = document.getElementById('tetris');
const context = canvas.getContext('2d');

// Modifie l'échelle du contexte pour adapter les pièces du jeu
context.scale(20, 20);

// Fonction pour vérifier et supprimer les lignes pleines
function arenaSweep() {
    let rowCount = 1;
    outer: for (let y = arena.length -1; y > 0; --y) {
        // Vérifie chaque case de la ligne pour savoir si elle est pleine
        for (let x = 0; x < arena[y].length; ++x) {
            if (arena[y][x] === 0) {
                continue outer; // Si une case est vide, la ligne n'est pas pleine
            }
        }

        // Si la ligne est pleine, elle est supprimée et une nouvelle ligne vide est ajoutée
        const row = arena.splice(y, 1)[0].fill(0);
        arena.unshift(row);
        ++y;

        // Augmente le score du joueur en fonction du nombre de lignes supprimées
        player.score += rowCount * 10;
        rowCount *= 2; // Double le multiplicateur de score à chaque ligne supprimée
    }
}

// Fonction pour vérifier si une pièce entre en collision avec l'arène
function collide(arena, player) {
    const m = player.matrix;
    const o = player.pos;
    for (let y = 0; y < m.length; ++y) {
        for (let x = 0; x < m[y].length; ++x) {
            // Vérifie la collision pour chaque case de la matrice de la pièce
            if (m[y][x] !== 0 &&
               (arena[y + o.y] &&
                arena[y + o.y][x + o.x]) !== 0) {
                return true; // Collision détectée
            }
        }
    }
    return false; // Aucune collision
}

// Fonction pour créer une matrice vide (représente l'arène)
function createMatrix(w, h) {
    const matrix = [];
    while (h--) {
        matrix.push(new Array(w).fill(0)); // Crée une nouvelle ligne remplie de 0
    }
    return matrix; // Retourne la matrice créée
}

// Fonction pour créer une pièce en fonction de son type
function createPiece(type)
{
    // Chaque type de pièce est représenté par une matrice de valeurs
    if (type === 'I') {
        return [
            [0, 1, 0, 0],
            [0, 1, 0, 0],
            [0, 1, 0, 0],
            [0, 1, 0, 0],
        ];
    } else if (type === 'L') {
        return [
            [0, 2, 0],
            [0, 2, 0],
            [0, 2, 2],
        ];
    } else if (type === 'J') {
        return [
            [0, 3, 0],
            [0, 3, 0],
            [3, 3, 0],
        ];
    } else if (type === 'O') {
        return [
            [4, 4],
            [4, 4],
        ];
    } else if (type === 'Z') {
        return [
            [5, 5, 0],
            [0, 5, 5],
            [0, 0, 0],
        ];
    } else if (type === 'S') {
        return [
            [0, 6, 6],
            [6, 6, 0],
            [0, 0, 0],
        ];
    } else if (type === 'T') {
        return [
            [0, 7, 0],
            [7, 7, 7],
            [0, 0, 0],
        ];
    }
}

// Fonction pour dessiner une matrice (arène ou pièce) à une position donnée
function drawMatrix(matrix, offset) {
    matrix.forEach((row, y) => {
        row.forEach((value, x) => {
            if (value !== 0) {
                context.fillStyle = colors[value]; // Choisit la couleur en fonction de la valeur
                context.fillRect(x + offset.x, y + offset.y, 1, 1); // Dessine un rectangle pour chaque case non vide
            }
        });
    });
}

// Fonction pour dessiner l'arène et la pièce du joueur
function draw() {
    context.fillStyle = '#000'; // Remplie l'arrière-plan en noir
    context.fillRect(0, 0, canvas.width, canvas.height); // Dessine l'arrière-plan

    drawMatrix(arena, {x: 0, y: 0}); // Dessine l'arène
    drawMatrix(player.matrix, player.pos); // Dessine la pièce du joueur
}

// Fonction pour fusionner la pièce du joueur avec l'arène (ajouter la pièce à l'arène)
function merge(arena, player) {
    player.matrix.forEach((row, y) => {
        row.forEach((value, x) => {
            if (value !== 0) {
                arena[y + player.pos.y][x + player.pos.x] = value; // Place la pièce dans l'arène
            }
        });
    });
}

// Fonction pour effectuer la rotation de la pièce
function rotate(matrix, dir) {
    // Transpose la matrice (échange les lignes et les colonnes)
    for (let y = 0; y < matrix.length; ++y) {
        for (let x = 0; x < y; ++x) {
            [
                matrix[x][y],
                matrix[y][x],
            ] = [
                matrix[y][x],
                matrix[x][y],
            ];
        }
    }

    // Si la direction est positive, inverse chaque ligne
    if (dir > 0) {
        matrix.forEach(row => row.reverse());
    } else {
        matrix.reverse(); // Si la direction est négative, inverse toute la matrice
    }
}

// Fonction pour déplacer la pièce du joueur vers le bas
function playerDrop() {
    player.pos.y++; // Déplace la pièce vers le bas
    if (collide(arena, player)) {
        player.pos.y--; // Annule le mouvement si la pièce entre en collision
        merge(arena, player); // Fusionne la pièce avec l'arène
        playerReset(); // Réinitialise la position du joueur
        arenaSweep(); // Supprime les lignes pleines
        updateScore(); // Met à jour le score du joueur
    }
    dropCounter = 0; // Réinitialise le compteur de chute
}

// Fonction pour déplacer la pièce du joueur horizontalement
function playerMove(offset) {
    player.pos.x += offset;
    if (collide(arena, player)) {
        player.pos.x -= offset; // Annule le mouvement si la pièce entre en collision
    }
}

// Fonction pour réinitialiser la position du joueur et générer une nouvelle pièce
function playerReset() {
    const pieces = 'TJLOSZI';
    player.matrix = createPiece(pieces[pieces.length * Math.random() | 0]); // Génère une pièce aléatoire
    player.pos.y = 0; // Position initiale en haut de l'arène
    player.pos.x = (arena[0].length / 2 | 0) - (player.matrix[0].length / 2 | 0); // Position horizontale centrée
    if (collide(arena, player)) {
        arena.forEach(row => row.fill(0)); // Réinitialise l'arène si la pièce entre en collision immédiatement
        player.score = 0; // Réinitialise le score
        updateScore(); // Met à jour le score
    }
}

// Fonction pour faire tourner la pièce
function playerRotate(dir) {
    const pos = player.pos.x;
    let offset = 1;
    rotate(player.matrix, dir);
    while (collide(arena, player)) {
        player.pos.x += offset; // Déplace la pièce pour éviter la collision
        offset = -(offset + (offset > 0 ? 1 : -1)); // Change la direction du déplacement
        if (offset > player.matrix[0].length) {
            rotate(player.matrix, -dir); // Annule la rotation si impossible
            player.pos.x = pos; // Restaure la position d'origine
            return;
        }
    }
}

// Compteur pour gérer le timing de la chute des pièces
let dropCounter = 0;
let dropInterval = 1000;

// Fonction de mise à jour du jeu
let lastTime = 0;
function update(time = 0) {
    const deltaTime = time - lastTime;

    dropCounter += deltaTime;
    if (dropCounter > dropInterval) {
        playerDrop(); // Fait tomber la pièce
    }

    lastTime = time;

    draw(); // Redessine l'arène et la pièce
    requestAnimationFrame(update); // Demande le prochain frame
}

// Fonction pour mettre à jour le score affiché
function updateScore() {
    document.getElementById('score').innerText = player.score;
}

// Écouteur d'événements pour les touches du clavier
document.addEventListener('keydown', event => {
    if (event.keyCode === 37) {
        playerMove(-1); // Déplacement vers la gauche
    } else if (event.keyCode === 39) {
        playerMove(1); // Déplacement vers la droite
    } else if (event.keyCode === 40) {
        playerDrop(); // Chute plus rapide
    } else if (event.keyCode === 81) {
        playerRotate(-1); // Rotation dans le sens antihoraire
    } else if (event.keyCode === 87) {
        playerRotate(1); // Rotation dans le sens horaire
    }
});

// Tableau des couleurs utilisées pour chaque type de pièce
const colors = [
    null,
    '#FF0D0D',
    '#110DFF',
    '#00B530',
    '#8C0094',
    '#FF9D00',
    '#38FFDB',
    '#38FCFF',
];

// Crée une arène vide
const arena = createMatrix(12, 20);

// Initialisation du joueur avec position et score
const player = {
    pos: {x: 0, y: 0},
    matrix: null,
    score: 0,
};

// Réinitialisation du joueur et démarrage du jeu
playerReset();
updateScore();
update();