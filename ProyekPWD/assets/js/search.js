search.onkeyup = () => {
 fetch("search.php?q="+search.value)
 .then(r=>r.json())
 .then(d=>{
   result.innerHTML="";
   d.forEach(x=>{
     result.innerHTML += `<p>${x.title}</p>`;
   });
 });
};
