// app.js sends AJAX request to WordPress when button is clicked, and
//  dmakes a POST request to WordPress's admin-ajax.php with the  data (ufp_ajax.ajax_url & ufp_ajax.nonce) localized from PHP to JavaScript 
// for making the AJAX request . The AJAX request is handled by the PHP function ufp_fetch_users() in ajax-handler.php, which then calls the
//  external API using the function ufp_get_users_from_api() in api-handler.php.
 // The response from the external API is processed and sent back to JavaScript as a JSON response,
 //  which is then used to update the DOM with the fetched user data.

//  app.js -> WordPress (admin-ajax.php) with the  data (ufp_ajax.ajax_url & ufp_ajax.nonce) -> PHP (ajax-handler.php) -> External API (api-handler.php)

    const btn = document.getElementById("ufp-btn");
    const output = document.getElementById("ufp-users");
    if(btn)
        {
            btn.addEventListener("click", function () {
                    // console.log("Button clicked");
                    // output.innerHTML = "Loading...";
                    
                    fetch(ufp_ajax.ajax_url, {
                        method: "POST", 
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        // Send data to WordPress via POST request using URLSearchParams to format the body correctly for application/x-www-form-urlencoded content type
                        body: new URLSearchParams({
                            action: "ufp_fetch_users",
                            nonce: ufp_ajax.nonce
                        })
                    })
                    .then(response =>  
                        //console.log("RAW RESPONSE:", response), // for debugging to check the raw response object we are getting from fetch in browser console;
                        
                        response.json())
                    .then(data => {
                         // console.log(data);
                          
                        if (!data.success) {
                            output.innerHTML = "Error: " + data.data;
                            return;
                        }
                        
                        let html = "";
                        
                        data.data.forEach(user => {
                            //console.log(user.company);
                        //    console.log(user.companyname);
                           html += `<p>${user.name} - ${user.email} - <strong><i>${user.companyname}</i></strong> - ${user.company}</p>`;
                            
                        });
                        
                        output.innerHTML = html;
                    })
                    .catch(error => {
                        output.innerHTML = "Something went wrong";
                        console.error(error);
                    });
                    
      });
    }
        