const btn = document.querySelector(".menu_btn")
    btn.addEventListener("click", ()=>{

      let menu = document.querySelector(".nav_links")
      menu.classList.toggle("open")

        
    })

  

    
   let center = document.querySelector(".center")
   
   document.addEventListener("click",(e)=>{
    let menu = document.querySelector(".nav_links")

    if (!menu.contains(e.target) && !btn.contains(e.target)) {
      menu.classList.remove("open")  
    }
    
    }) 

    // activation btn pour even
    
    const btnEven = document.querySelector(".ajouter_even")
    const btnEvenBg = document.querySelector(".blockeven_bg")
       btnEven.addEventListener("click", ()=>{

      let blockEven = document.querySelector(".blockeven")
       blockEven.classList.add("ajout_even") 
       btnEvenBg.style.display = "block" 

    })
    
      
   let croix = document.querySelector(".fa-croix")
       croix.addEventListener("click", ()=>{

      let blockEven = document.querySelector(".blockeven")
      let blockEvenbg = document.querySelector(".blockeven_bg")
       blockEven.classList.remove("ajout_even") 
       blockEvenbg.style.display = "none"

    })

   
   
   