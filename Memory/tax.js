let imageSource=[
    ["imageMemory/img1.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img2.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img3.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img4.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img5.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img6.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img7.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img8.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img9.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img10.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img11.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img12.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img13.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img14.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img15.jpg","imageMemory/back.jpg" ],
    ["imageMemory/img16.jpg","imageMemory/back.jpg" ]
];
//#########DECLARATION VARIABLE GLOBALE###################################################
let nbSelected=false;                       //teste si un carte est déjà selectionné
let crtFinded=new Array(16).fill(-1);       //stocke la valeur des carte déjà trouvé par l'utilisateur pour éviter la répétition
let imageGlobale1;                          //stocke l'élément img selectionné en premier
let imageGlobale2;                          //stocke l'élément img selectionné en deuxième
let selected=-1;                            //stocke l'image déjà selectionné, prend l'indice de l'image
let valeur1=0;                              //Stocke la valeur de l'image
let valeur2=0;                              //Stocke la valeur de l'image
let niveau=900;                             //stocke le niveau(nombre de ms), moyen par défaut
let nbCase=8;                               //stocke le nombre de case, 8 par defaut
let nbPaire=0;                              //stocke les nombres de pairs trouvés
let nbCoup=0;                               //stocke les nombres de coup joués
//########################################################################################
function bienvenue(){
    window.open("bienvenue.html", "Bienvenue", 'width=350, height=200, top=200, left=400');
}
function initialisation(nombreCarte){//joue les chiffre pour prendre les photos dans le tableau en fonction de l'indice
    let tableau1= new Array(nombreCarte).fill(0);//contient les cartes random
    let tableau2= new Array(nombreCarte/2).fill(0);//contient le nombre de carte déjà donné
    let compteur=0;
    while(compteur<nombreCarte){
        let rand=Math.floor(Math.random()*(nombreCarte/2));//donne des valeurs aléatoires compris entre 0 et le nombre de carte/2(exclus)
        if(tableau2[rand]<2){//teste si le valeur rand est déjà donné 2 fois(le tableau stocke le nombre de repetition en fonction de l'indice)
            tableau1[compteur]=rand;
            tableau2[rand]++;
            compteur++;
        }
    }
    return tableau1;
}


function afficher1(VALUE){//affiche la première carte
    imageGlobale1.src=imageSource[VALUE][0];
    nbSelected=true;
}

function afficher2(VALUES){//affiche la deuxième carte
    imageGlobale2.src=imageSource[VALUES][0];
}

function ajouter(valeur){//ajouter la valeur de la carte séléctionné seulement si ils sont paires, prend la valeur de l'image
    crtFinded.push(valeur);
}

function comparer(){//compare la valeur des images selectionnés, renvoie true si paire
    if(valeur1===valeur2)
        return true;
    else
        return false;
}

function liberer(){//libère les variables
    imageGlobale1=undefined;
    imageGlobale2=undefined;
    nbSelected=false;
    valeur1=0;
    valeur2=0;
}
function close(){//ferme les images
   
    imageGlobale1.src=imageSource[valeur1][1];
    imageGlobale2.src=imageSource[valeur2][1];
    }
function Niveau(niv){//change le niveau
    niveau=niv;
}
function ferme(){//ferme  les images
    setTimeout(function(){
        close();
        liberer();
        selected=-1;
       },niveau);
}

function victoire(){//affiche la victoire, prend comme argument nombre de case
    if(nbCase/2===nbPaire){
        window.open("victoire.html", "", 'width=350, height=200, top=200, left=400, toolbar=no, menubar=no');
        document.querySelector('.rej').addEventListener("click", function(){
            window.close();
            window.opener.location.reload();
        });
    }
}

function affichageMenu(){
    document.write('<h1><strong>ELDEN RING MEMORY</strong></h1>');
    document.write('<div style="display: flex;"><p style="margin-left: 230px; font-size: small;">Nombre de Paires trouvés:</p><p class="paireFinded" style="font-size: small;"></p> </div>');
    document.write('<div style="display: flex; ">');
    document.write('<p style="margin-left: 230px; font-size: small;">Nombre de coup joués:</p><p class="coupJoué" style="font-size: small;"></p><p style="margin-left: 350px;font-size: small;">Nombre de points gagnés:</p> <p class="p" style="font-size: small;"></p>');
    document.write('</div>');
    document.write('<div style="display: flex;">');
    document.write('<label style="font-size: small;" >Niveau de difficulté');
    document.write('<select name="" id="" class="niveau" style="font-size: small;">');
    document.write('<option style="font-size: small;" value="2000">Facile</option>');
    document.write('<option style="font-size: small;" value="900" selected>Moyen</option>');
    document.write('<option style="font-size: small;" value="300">Difficile</option>');
    document.write('</select>');
    document.write('</label>');
    document.write('<label style="margin-left: 250px;" >Nombre de case');
    document.write(' <select name="" class="nombreCase" id="" onclick="">');
    document.write('<option value="4" >4</option>');
    document.write('<option value="8" selected>8</option>');
    document.write('<option value="12">12</option>');
    document.write('<option value="16">16</option>');
    document.write('</select>');
    document.write('</label>');
    document.write('<button style="margin-left: 350px;" onclick="location.reload()">Rejouer</button>');
    document.write('</div>');
    document.write('<div class=".image">');//conteneur de l'image debut
    affichageCarte(8);//afficher 8 cartes par défaut
    
    document.querySelector('.niveau').addEventListener("click", function(e){//change le niveau
        Niveau(parseInt(e.target.value, 10));
    });

    document.querySelector('.nombreCase').addEventListener("click", function(e){//affiche les cartes
        document.querySelector(".devine").remove();//enlève d'abord les images qui se trouvaient là avant
        nbCase=parseInt(e.target.value, 10);
        affichageCarte(parseInt(e.target.value, 10));
    });

    document.write('</div>');//Conteneur de l'image fin
    
    document.write('<style> body{background-image: url("imageMemory/fondec.jpg"); background-size: cover; background-attachment: fixed;} h1{text-shadow: 1px -1px 12px black;text-align: center;color: rgb(251, 231, 15);font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;font-style: italic;}');
    document.write('p{color: rgb(209, 235, 235);} button{background-color: rgb(244, 255, 86);transition: 0.7s;} select{background-color: rgb(244, 255, 86);transition: 0.7s;}');
    document.write(' button:hover{transition: 0.7s;padding-left:3px;padding-top:3px;padding-bottom:3px;padding-right:3px;background-color:(252, 252, 187);}');
    document.write('label{color: rgb(209, 235, 235);} select:hover{transition: 0.7s;padding-left:3px;padding-top:3px;padding-bottom:3px;padding-right:3px;background-color:(252, 252, 187);}</style>');
}

function appelCarte(crt){//change les cartes en fonction du choix de l'utilisateur
   document.querySelector(".image").innerHTML='';
   document.querySelector(".image").innerHTML=affichageCarte(parseInt(crt.value, 10));
}
function score(){//affiche les scores
    nbCoup++;
    document.querySelector('.p').textContent=nbPaire;
    document.querySelector('.paireFinded').textContent=nbPaire;
    document.querySelector('.coupJoué').textContent=nbCoup;
}

function affichageCarte(nbCarte){
    let carteAafficher=initialisation(nbCarte);
    document.write("<table align='center' cellspacing='1' cellpadding='1' class='devine' > ");
    for(let i=0; i<nbCarte;i++){
        if((i)%4==0)
            document.write("<tr >");//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
            document.write("<td ><img  src='"+imageSource[carteAafficher[i]][1]+"' width='230' height='250' data-value='"+carteAafficher[i]+"' data-indice='"+i+"' onclick='clicker(this);' ></td>");//affiche les cartes aleatoirement en suivant l'ordre du tableau tableau1
        if((i+1)%4==0)
            document.write("</tr>");//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
    }
    document.write("</table>");
}

function recommencer(){//reinitialise tous les variables
    nbSelected=false;                
    crtFinded=new Array(16).fill(-1);
    imageGlobale1=undefined;                   
    imageGlobale2=undefined;                   
    selected=-1;                     
    valeur1=0;                       
    valeur2=0;                       
}

function clicker(IMG){//Verifie chaque coup joué, prend l'élément image
    if(!crtFinded.includes(parseInt(IMG.dataset.value,10)) && selected!=(parseInt(IMG.dataset.indice,10))){//Teste si l'image n'est pas encore selectionné
        if(nbSelected===false){
            imageGlobale1=IMG;
             valeur1=parseInt(imageGlobale1.dataset.value,10);
             let indice1=parseInt(imageGlobale1.dataset.indice,10);
            afficher1(valeur1);
            selected=indice1;
        }
        else{
            imageGlobale2=IMG;
            valeur2=parseInt(imageGlobale2.dataset.value,10);
            afficher2(valeur2);
            let indice2=parseInt(imageGlobale2.dataset.indice,10);
            if(comparer()==true){
                nbPaire++;
                crtFinded.push(valeur1);
                liberer();
            }
            else{
               ferme();
            }
            score();
        }
        victoire();
    }
}