

$(document).ready(function(){
    // newnoteworthy owl carousel
    $("#newnoteworthy .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 2
            },
            600: {
                items: 4
            },
            1000 : {
                items: 6
            }
        }
    });

    // summer reads owl carousel
    $("#summerreads .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 2
            },
            600: {
                items: 4
            },
            1000 : {
                items: 6
            }
        }
    })

    // pre order book owl carousel
    $("#preorderbooks .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 1
            },
            600: {
                items: 5
            },
            1000 : {
                items: 5
            }
        }
    })

    // half priced book owl carousel
    $("#halfpricedbooks .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 1
            },
            600: {
                items: 5
            },
            1000 : {
                items: 5
            }
        }
    })

    // FA book owl carousel
    $("#Featuredauthors .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 1
            },
            600: {
                items: 6
            },
            1000 : {
                items: 6
            }
        }
    })

    // Fiction book owl carousel
    $("#fictionBooks .owl-carousel").owlCarousel({
        loop: false,
        nav: false,
        dots: false,
        responsive : {
            0: {
                items: 1
            },
            600: {
                items: 5
            },
            1000 : {
                items: 5
            }
        }
    })


    
    // Initialize Owl Carousel for nonfiction books
    $("#nonfictionBooks .owl-carousel").owlCarousel({
        loop: false, // Disable loop
        margin: 10, // Set margin between items
        nav: false, // Disable navigation buttons
        dots: false, // Disable navigation dots
        responsive: {
            0: {
                items: 1 // Show one item on small screens
            },
            768: {
                items: 5 // Show three items on larger screens
            }
        }
    });

    // Initialize Owl Carousel for BM books
    $("#BMBooks .owl-carousel").owlCarousel({
        loop: false, // Disable loop
        margin: 10, // Set margin between items
        nav: false, // Disable navigation buttons
        dots: false, // Disable navigation dots
        responsive: {
            0: {
                items: 1 // Show one item on small screens
            },
            768: {
                items: 5 // Show three items on larger screens
            }
        }
    });

    // Productpagehalfpriced book owl carousel
    $("#halfpricedbooksProductpage .owl-carousel").owlCarousel({
        loop: false,
        nav: true,
        dots: true,
        responsive : {
            0: {
                items: 1
            },
            600: {
                items: 4
            },
            1000 : {
                items: 4
            }
        }
    })

    // product qty section
    let $qty_up = $(".qty .qty-up");
    let $qty_down = $(".qty .qty-down");
    let $input = $(".qty .qty_input");

    // click on qty up button
    $qty_up.click(function(e){
        let $input = $(`.qty_input[data-id='${$(this).data("id")}']`);
        if($input.val() >= 1 && $input.val() <= 9){
            $input.val(function(i, oldval){
                return ++oldval;
            });
        }
    });

    // click on qty down button
    $qty_down.click(function(e){
        let $input = $(`.qty_input[data-id='${$(this).data("id")}']`);
        if($input.val() > 1 && $input.val() <= 10){
            $input.val(function(i, oldval){
                return --oldval;
            });
        }
    });

}); 

// Function to parse URL parameters
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    var regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    var results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
};


function showBookSection(bookId) {
    // Hide all book sections
    var bookSections = document.querySelectorAll('.py-3');
    bookSections.forEach(function(section) {
        section.style.display = 'none';
    });

    // Show the clicked book section
    var clickedSection = document.getElementById(bookId);
    clickedSection.style.display = 'block';
}

    //Get the book parameter from the URL
    var selectedBook = getUrlParameter('book');

    //Show the corresponding book section.
    if (selectedBook === 'book1') {
        showBookSection('book1Section');
    } else if (selectedBook === 'book2') {
        showBookSection('book2Section');
    } else if (selectedBook === 'book3') {
        showBookSection('book3Section');
    }else if (selectedBook === 'book4') {
        showBookSection('book4Section');
    }else if (selectedBook === 'book5') {
        showBookSection('book5Section');
    }else if (selectedBook === 'book6') {
        showBookSection('book6Section');
    }else if (selectedBook === 'book7') {
        showBookSection('book7Section');
    }else if (selectedBook === 'book8') {
        showBookSection('book8Section');
    }else if (selectedBook === 'book9') {
        showBookSection('book9Section');
    }else if (selectedBook === 'book10') {
        showBookSection('book10Section');
    }else if (selectedBook === 'book11') {
        showBookSection('book11Section');
    }else if (selectedBook === 'book12') {
        showBookSection('book12Section');
    }else if (selectedBook === 'book13') {
        showBookSection('book13Section');
    }else if (selectedBook === 'book14') {
        showBookSection('book14Section');
    }else if (selectedBook === 'book15') {
        showBookSection('book15Section');
    }else if (selectedBook === 'book16') {
        showBookSection('book16Section');
    }else if (selectedBook === 'book17') {
        showBookSection('book17Section');
    }else if (selectedBook === 'book18') {
        showBookSection('book18Section');
    }else if (selectedBook === 'book19') {
        showBookSection('book19Section');
    }else if (selectedBook === 'book20') {
        showBookSection('book20Section');
    }else if (selectedBook === 'book21') {
        showBookSection('book21Section');
    }else if (selectedBook === 'book22') {
        showBookSection('book22Section');
    }else if (selectedBook === 'book23') {
        showBookSection('book23Section');
    }else if (selectedBook === 'book24') {
        showBookSection('book24Section');
    }else if (selectedBook === 'book25') {
        showBookSection('book25Section');
    }


 

document.addEventListener('DOMContentLoaded', function() {
    // Get all carousel items
    const carouselItems = document.querySelectorAll('.owl-carousel .item');

    // Iterate over each carousel item
    carouselItems.forEach(function(item) {
        // Get the original price span element within the current item
        const originalPriceElement = item.querySelector('.original-price');

        // Check if originalPriceElement exists before accessing its innerText
        if (originalPriceElement) {
            // Parse the original price value (remove 'Rs.' and convert to number)
            const originalPrice = parseFloat(originalPriceElement.innerText.replace('Rs.', '').trim());

            // Calculate the discounted price (original price / 2)
            const discountedPrice = originalPrice / 2;

            // Create a new span element for the discounted price
            const discountedPriceElement = document.createElement('span');
            discountedPriceElement.innerText = `Rs.${discountedPrice}`;

            // Insert the discounted price element after the original price element
            originalPriceElement.parentNode.insertBefore(discountedPriceElement, originalPriceElement.nextSibling);
        }
    });
});


//forloginpage
$(document).ready(function() {
    $('input[type=radio][name=paymentMethod]').change(function() {
        if (this.value === 'upi') {
            $('.upi-id').show();
            $('#upiID').attr('required', true);
        } else {
            $('.upi-id').hide();
            $('#upiID').attr('required', false);
        }
    });
});

//search
function searchBooks() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const bookItems = document.querySelectorAll('.book-item, .item.py-2');
    let found = false;

    console.log('Search Query:', query); // Log the search query
    console.log('Number of book items:', bookItems.length); // Log the number of book items

    // Hide all sections except the header and footer
    const mainSections = document.querySelectorAll('section');
    mainSections.forEach(section => section.style.display = 'none');

    bookItems.forEach(item => {
        const titleElement = item.querySelector('.book-title');
        const authorElement = item.querySelector('.book-author');

        console.log('Book Item:', item); // Log each book item
        console.log('Title Element:', titleElement); // Log the title element
        console.log('Author Element:', authorElement); // Log the author element

        if (titleElement && authorElement) {
            const title = titleElement.textContent.toLowerCase();
            const author = authorElement.textContent.toLowerCase();

            console.log('Title:', title); // Log the title text
            console.log('Author:', author); // Log the author text

            if (title.includes(query) || author.includes(query)) {
                item.style.display = 'block';
                found = true;
            } else {
                item.style.display = 'none';
            }
        }
    });

    if (!found) {
        alert('No books found matching your search criteria.');
    }

    // Show the results section if there are matches
    if (found) {
        const resultsSection = document.createElement('section');
        resultsSection.className = 'results-section';
        resultsSection.innerHTML = '<h1 class="results-heading">Search Results</h1>';
        
        bookItems.forEach(item => {
            if (item.style.display === 'block') {
                resultsSection.appendChild(item);
            }
        });

        // Center the results section
        resultsSection.style.display = 'flex';
        resultsSection.style.flexDirection = 'column';
        resultsSection.style.justifyContent = 'center';
        resultsSection.style.alignItems = 'center';
        resultsSection.style.marginBottom = '50px'; // Adjust as needed to prevent overlap with the footer

        // Get the footer element
        const footer = document.querySelector('footer');

        // Insert the results section before the footer
        footer.parentNode.insertBefore(resultsSection, footer);
    }
}

//subscribe
document.getElementById('subscribeForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the form from submitting the traditional way

    const emailInput = document.getElementById('emailInput');
    const emailValue = emailInput.value;

    // Validate the email
    const emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

    if (emailPattern.test(emailValue)) {
        alert('Subscribed! You will receive the updates.');
        // Optionally, you can clear the input field
        emailInput.value = '';
    } else {
        alert('Please enter a valid Gmail address ending with @gmail.com');
    }
});



