function changeDonnee(div,lepr){
    let image=div.querySelector('.imageinfo').textContent;
    div.querySelector('image').style.backgroundImage="url("+image+")";
}



function afficheUnproduit(leproduit){
    //alert('wsh');
        var accueil=document.querySelector('.ici');
        //accueil.innerHTML=prod.innerHTML;
        //alert(leproduit.querySelector('.imageinfo').textContent);
        var imgproduit=leproduit.querySelector('.imageinfo').textContent;//source de l'image
        //alert(leproduit.querySelector('.d').textContent);
        accueil.innerHTML="<div class='unprod'></div>";//fait apparaitre un nouveau div déjà fait en css
       idDuprod=leproduit.querySelector('.idpro').textContent;
        fetch('../brouillon.html')
  .then(response => response.text())
  .then(data => {
    // Sélectionne la div créée dynamiquement
    var temp=document.createElement('div');
    temp.innerHTML=data;
    temp.querySelector('.image').style.backgroundImage="url('"+imgproduit+"')";//affice l'image du produit lorsqu'on le clique
    temp.querySelector('.titre').textContent=leproduit.querySelector('.titr').textContent;//affiche le titre et le prix
    temp.querySelector('.description').textContent=leproduit.querySelector('.d').textContent;
    temp.querySelector('.icon').src='../icon/supprimer.png';
    temp.querySelector('.supprimer').onclick=function(){
      alert('bibity be ty id ty='+idDuprod);
    };

    const conteneur = document.querySelector('.unprod');
    conteneur.innerHTML = temp.innerHTML;//copie le data dans un prod
  })
  .catch(error => console.error('Erreur de chargement :', error));

}

