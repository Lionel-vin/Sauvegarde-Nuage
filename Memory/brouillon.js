function affichageCarte(nbCarte){

    var affichage=new Array((nbCarte*2)+2).fill("");    
    let carteAafficher=initialisation(nbCarte);
    affichage[0]="<table align='center' cellspacing='1' cellpadding='1' > ";
    let i=0;
    while(i<affichage.length){
        if((i)%4==0){
            affichage[i]="<tr>";//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
            i++;
        }
        affichage[i]="<td><img src='"+imageSource[carteAafficher[i]][1]+"' width='230' height='250' data-value='"+carteAafficher[i]+"' data-indice='"+i+"' onclick='clicker(this);' ></td>";//affiche les cartes aleatoirement en suivant l'ordre du tableau tableau1
        i++;
        if((i+1)%4==0){
            affichage[i]="</tr>";//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
            i++;
        }
    }
    affichage[affichage.length-1]="</table>";
    
}




function affichageCarte(nbCarte){

    
    let carteAafficher=initialisation(nbCarte);
    document.write("<table align='center' cellspacing='1' cellpadding='1' > ");
    for(let i=0; i<nbCarte;i++){
        if((i)%4==0)
            document.write("<tr>");//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
        document.write("<td><img src='"+imageSource[carteAafficher[i]][1]+"' width='230' height='250' data-value='"+carteAafficher[i]+"' data-indice='"+i+"' onclick='clicker(this);' ></td>");//affiche les cartes aleatoirement en suivant l'ordre du tableau tableau1
        if((i+1)%4==0)
            document.write("</tr>");//permet de ne pas depasser de 4 colonnes d'image utilisé comme <br>
    }
    document.write("</table>");
}


function test(){
    document.querySelector('.tester').addEventListener("change", function(e){
        document.querySelector('.tsentsy').innerHTML="";
    })
}
