document.addEventListener('DOMContentLoaded', () => {

    const scoreDisplay = document.getElementById('score')
    const width = 28
    let score = 0
    const grid = document.querySelector('grid')
    const layout = [
            1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,
            1,0,0,0,0,0,0,0,0,0,0,0,0,0,1,1,0,0,0,0,0,0,0,0,0,0,0,0,1
            1,0,1,1,0,1,1,1,1,1,1,1,1,0,1,1,0,1,1,1,
            1,0,1,0,0,0,0,0,0,0,0,0,0,0,0,1,0,0,0,1,
            1,0,1,0,1,1,1,1,1,1,1,1,1,1,0,1,1,1,0,1,
            1,0,1,0,1,0,0,0,0,1,0,0,0,1,0,1,0,0,0,1,
            1,0,1,0,1,0,1,1,0,1,0,1,1,1,0,1,1,1,0,1,
            1,0,0,0,0,0,1,1,0,0,0,0,1,0,0,0,0,0,0,1,
            1,1,1,1,0,1,1,1,1,1,1,1,1,0,1,1,1,1,1,1,
            1,0,0,1,0,0,0,0,0,0,0,0,0,0,1,0,0,0,1,1,
            1,0,1,1,1,1,1,1,1,1,1,1,1,1,1,0,1,1,1,1,
            1,0,1,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,1,
            1,1,1,0,1,1,1,1,1,1,1,1,1,1,1,1,1,1,0,1,
            1,0,0,0,1,4,4,4,4,4,4,4,4,4,1,0,0,0,1,1,
            1,0,1,1,1,4,2,2,2,2,2,2,2,4,1,1,1,0,1,1,
            1,0,1,4,4,4,2,4,4,4,4,4,2,4,4,4,1,0,1,1,
            1,0,1,4,2,2,2,2,2,2,2,2,2,2,2,4,1,0,1,1,
            1,0,1,4,4,4,4,4,4,4,4,4,4,4,4,4,1,0,1,1,
            1,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,1,1,
            1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1,1








    ]
    /*  // 0 - pac-dots
        // 1 - wall
        // 2 - ghost-lair
        // 3 - power-pellet
        // 4 - empty
    */
   const squares =[]

   // Crée le plateau de jeu
   function createBoard() {
    for(let i = 0; i < layout.length; i++) {
        const square = document.createElement('div')
        grid.appendChild(square)
        squares.push(square)

        if(layout[i] === 0) {
            square[i].classList.add('pac-dot')
        } else if (layout[i] === 1) {
            squares[i].classList.add('wall')
        } else if (layout[i] === 2) {
            squares[i].classList.add('ghost-lair')
        } else if (layout[i] === 3) {
            squares[i].classList.add('power-pellet')
        } 
    }
}
createBoard()

let pacmanCurrentIndex = 490
squares[pacmanCurrentIndex].classList.add('pac-man')

function movePacman(e) {
    squares[pacmanCurrentIndex].classList.remove('pac-man')
    switch(e.keyCode) {
        case 37: // gauche
            if(pacmanCurrentIndex % width !== 0 && !squares[pacmanCurrentIndex -1].classList.contains('wall'))
                pacmanCurrentIndex -= 1
            break
        case 38: // haut
            if(pacmanCurrentIndex - width >= 0 && !squares[pacmanCurrentIndex - width].classList.contains('wall'))
                pacmanCurrentIndex -= width
            break
        case 39: // droite
            if(pacmanCurrentIndex % width < width - 1 && !squares[pacmanCurrentIndex +1].classList.contains('wall'))
                pacmanCurrentIndex += 1
            break
        case 40: // bas
            if(pacmanCurrentIndex + width < width * width && !squares[pacmanCurrentIndex + width].classList.contains('wall'))
                pacmanCurrentIndex += width
            break
    }

    squares[pacmanCurrentIndex].classList.add('pac-man')
    pacDotEaten()
    powerPelletEaten()
    checkForGameOver()
    checkForWin()
    }
    document.addEventListener('keyup', movePacman)

    // Mange les pac-dots
    function pacDotsEaten() {
        if (squares[pacmanCurrentIndex].classList.contains('pac-dots')) {
            score++
            scoreDisplay.innerHTML = score
            squares[pacmanCurrentIndex].classList.remove('pac-dot')
        }
    }

    // ce qui se passe quand vous mangez une super-pastille
    function powerPelletEaten() {
        if (squares[pacmanCurrentIndex].classList.contains('power-pellet')) {
            score +=10
            ghosts.forEach(ghost => ghost.isScared = true)
            setTimeout(unScareGhosts, 10000)
            squares[pacmanCurrentIndex].classList.remove('power-pellet')
        }
    }

    // arreter le clignotement des fantomes
    function unScareGhosts () {
        ghosts.forEach(ghost => ghost.isScared = false)
    }

    // créer des fantomes en utilisant des constructeurs
    class Ghost {
        constructor(className, startIndex, speed) {
            this.className = className
            this.startIndex = startIndex
            this.speed =speed
            this.CurrentIndex = startIndex
            this.isScared = false
            this.timerId = NaN        
        }
    }

    // Tous mes fantomes
    ghosts = [
        new Ghost('blinky', 348, 250),
        new Ghost('pinky', 376, 400),
        new Ghost('inky', 351, 300),
        new Ghost('clyde', 379, 500),        
    ]

    // dessiner mes fantomes sur la grille
    ghosts .forEach(ghost => {
        squares[ghost.CurrentIndex].classList.add(ghost.className)
        squares[ghost.CurrentIndex].classList.add('ghost')
    })

    // Déplacer les fantomes de manière aléatoire
    ghosts.forEach(ghost => moveGhost(ghost))

    function moveGhost(ghost) {
        const directions = [-1, +1, width, -width]
        let directions = direction[Math.floor(Math.random() * directions.length)]

        ghost.timerId = setInterval(function() {
            // si la prochaine case ou votre fantome va se rendre ne contient pas de fantome et ne contient pas de mur
            if (!squares[ghost.CurrentIndex + direction].classList.contains('ghost') &&
                !squares[ghost.CurrentIndex + direction].classList.contains('wall') ) {
                    // supprimer les classes des fantomes
                    squares[ghost.CurrentIndex].classList.remove(ghost.className)
                    squares[ghost.CurrentIndex].classList.remove('ghost', 'scared-ghost')
                    // se deplacer dans cet espace
                    ghost.CurrentIndex += direction
                    squares[ghost.CurrentIndex].classList.add(ghost.className, 'ghost')
                    // sinon, trouvez une nouvelle direction aléatoire dans laquelle aller
                } else direction = direction[Math.floor(Math.random() * directions.lenght)]
                // si le fantome est actuellement effrayé
                if (ghost.isScared) {
                    squares[ghost.CurrentIndex].classList.add('scared-ghost')
                }

                // si le fantome est actuellement effrayé er que Pacman est dessus
                if(ghost.isScared && squares[ghost.CurrentIndex].classList.contains('pac-man')) {
                    squares[ghost.CurrentIndex].classList.remove(ghost.className, 'ghost', 'scared-ghost')
                    ghost.CurrentIndex =ghost.startIndex
                    score +=100
                    squares[ghost.CurrentIndex].classList.add(ghost.className, 'ghost')
                }
                checkForGameOver()
        
        }, ghost.speed)
    }
    // Vérifier si la partie est terminé
    function checkForGameOver() {
        if (squares[pacmanCurrentIndex].CurrentIndex.contains('ghost') &&
        !squares[pacmanCurrentIndex].classList.contains('scared-ghost')) {
           ghosts.forEach(ghost => clearInterval(ghost.timerId))
           document.removeEventListener('keyup', movePacman)
           setTimeout(function(){ alert ("Game Over"); }, 500) 
        }
    }

    // Vérifier la victoire - plus c'est lorsque le score est atteint
    function checkForWin() {
        if (score === 274) {
            ghosts.forEach(ghost => clearInterval(ghost.timerId))
            document.removeEventListener('keyup', movePacman)
            setTimeout(function() { alert("You have WON"); }, 500)
        }
    }