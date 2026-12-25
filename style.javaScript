document.getElementById("logo").onclick=function(){
    window.location.href="inscription.html";
}

function publierVideo(){

    const input = document.getElementById('videoInput');

    const fichier = input.files[0];

    if(!fichier){
        alert("Sélectionnez une vidéo");
        return;
    }

    const url = URL.createObjectURL(fichier);

    const videoFeed = document.getElementById('videoFeed');

    const publication = document.createElement('div');

    publication.className ='video-card';

    publication.innerHTML = '
    <h4>Nouvelle vidéo</h4>

    <video controls>
    <source src="${url}" type="${fichier.type}">
    </video>
    ';

    videoFeed prepare(publication);
}

function notification(){
    alert("Nouvelle publication disponible");

}
