let val1, val2, resultat=0, operation="itsy", ope;
//fonction pour prendre les valeurs
function recuperer1(){
   do{
    val1=prompt("Entrer le premier nombre");
   }while(isNaN(val1));
   val1=parseInt(val1);
   //alert(val1+"de type"+typeof val1);
}
function recuperer2(){
    do{
        val2=prompt("Entrer le deuxième nombre");
    }while(isNaN(val2));
    val2=parseInt(val2);
    //alert(val2+"de type"+typeof val2);
}
function tay(){
    //alert("marche");
}



function addition(){
    
    resultat=val1+val2;
    operation="L'addition";
}
function soustraction(){
   
    resultat=val1-val2;
    operation="La soustraction";
}
function multiplication(){
    
    resultat=val1*val2;
    operation="La multiplication";
}
function division(){
    if(val2===0)
        resultat="impossible";
    else
        resultat=val1/val2;
    operation="La division";
}
function bonus(){
    
}

function affichage(){//affiche le 1er nombre et le 2 eme nombre et les resultats
    
    document.querySelector('.calcul').textContent="Calcul de "+operation;
    document.querySelector('.calcul').style.color="red";
    document.querySelector('.nb1').innerHTML="<p>Le premier nombre est: "+val1+"</p>";  
    document.querySelector('.nb2').innerHTML="<p>Le deuxième nombre est: "+val2+"</p>";
    document.querySelector('.calc').innerHTML="<p>"+operation+" de "+val1+" et de "+val2+"= "+resultat+"</p>";
}
function masosotra(vr){
    switch(vr){
        case 0:
            ope=0;
            break;
        case 1:
            ope=1;
            break;
        case 2:
            ope=2;
            break;
        case 3:
            ope=3;
            break;
        default:
           alert("tsy nandalo le nasosotra");
    }
    localStorage.setItem('ope', ope);
}
function commence(){
    ope=localStorage.getItem('ope');
    //alert(ope+" est de type "+typeof ope);
    recuperer1();
    recuperer2();
    
    switch(ope){
        case "0":
            addition();
            break;
        case "1":
            soustraction();
            break;
        case "2":
            multiplication();
            break;
        case "3":
            division();
            break;
        default:
            alert("mbola undefined le ope");
    }
    affichage();

}

