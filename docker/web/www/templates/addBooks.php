<!-- 
 Sources used: https://www.w3schools.com/jsref/prop_element_classlist.asp, https://www.w3schools.com/js/js_array_methods.asp#mark_splice
-->

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, added html and style, added script to get book results and be able to select and deselect books, added conditioning so only 1 book can be selected per review ">
        <meta name="author" content="Charvi Konduru - wmd5vb, wrote part of code to parse data of searched books">
        <meta name="title" content="Bookshelf Add Book Page">
        <title>BookShelf - Add Book</title>
        <link rel="stylesheet" href="styles/main.css">
        <style>
            .book-result {
                flex: 150px;
                height: 250px;
                border: 1px solid;
                border-radius: 5px;
                padding: 15px;
                font-size: smaller;
            }

            .book-result img {
                width: 50px;
                height: 100px;
            }

            .selected {
                font: bold;
                flex: 150px;
                height: 250px;
                border: 1px solid;
                border-radius: 5px;
                padding: 15px;
                font-size: smaller;
            }

            .selected h3 {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <section class="banner">
            <div class="logo">
                <img src="bookshelf_logo.png" alt="a bookshelf with two shelves. books on the top shelf and the bottom shelf divided into two sections: one with a vase and one with more books">
                <h1>BookShelf</h1>
            </div>
            <nav>
                <h2><a href="?command=home">home</a></h2>
                <h2><a href="?command=collection">collections</a></h2>
                <h2><a href="?command=read-list">read-list</a></h2>
                <h2><a href="?command=review">reviews</a></h2>
                <h2><a href="?command=profile">profile</a></h2>
                <h2><a href="?command=login">login</a></h2> 
                <h2><a href="?command=logout">logout</a></h2> 
            </nav>
            <div class="search-box">
                <form id="book-search-form" style="display: flex; align-items: center;">
                    <button type="submit"><img src="search_icon.png" alt="magnifying glass search icon"></button>
                    <input type="text" id="search-input" placeholder="search" required>
                </form>
            </div>
        </section>
        <div class="login-box" style="width: 80%;">
            <section class="login-form">
                <h2>Add Book to <?=$type?></h2>

                    <div class="container">
                        <h3>Title: <?=$type_title?></h3>

                        <input type="hidden" value=<?=$type?> id="type" name="type">
                        <input type="hidden" value=<?=$type_title?> name="type_title">
                        <div id="error"></div>
                                      
                        <div class="input-row">  
                            <form id="add-book-search-form" onsubmit="return false;" style="display: flex; align-items: center;">      
                                <label for="add-search-input">Find Book: </label>
                                <input type="text" id="add-search-input" placeholder="Find Book" required>
                                <button style="background-color: transparent; border: none; cursor: pointer;" type="submit"><img style="width: 25px; height: auto;" src="search_icon.png" alt="magnifying glass search icon"></button>
                            </form>
                        </div>

                        <p style="font-size: smaller;">Click a book from <i>Search Results</i> to select it, or click a book from <i>Currently Selected</i> to remove it</p>

                        <p>Currently Selected:</p>
                        <table class="recent-reads-table">
                            <tr>
                                <th scope="col"><div style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: flex-start; padding-left: 20px; padding-right: 20px;" id="selected-results"></div></th>
                            </tr>
                        </table>
                        <hr>
                        <p>Search Results: </p>
                        <table class="recent-reads-table">
                            <tr>
                                <th scope="col"><div style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: flex-start; padding-left: 20px; padding-right: 20px;" id="add-search-results"></div></th>
                            </tr>
                        </table>   
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const searchForm = document.getElementById('add-book-search-form');
                                const searchInput = document.getElementById('add-search-input');
                                const resultsDiv = document.getElementById('add-search-results');
                                const selectedDiv = document.getElementById('selected-results');
                                const hiddenSendSelect = document.getElementById('send-select');
                                const formType = document.getElementById("type");

                                if (!searchForm || !searchInput || !resultsDiv || !selectedDiv || !hiddenSendSelect) return;
                                
                                const selectId = [];
                                searchForm.addEventListener('submit', function(e) {
                                    e.preventDefault();
                                    const query = searchInput.value.trim();
                                    if (!query) return;

                                    fetch(`index.php?command=searchBooks&q=${encodeURIComponent(query)}`, {
                                        method: 'GET',
                                        credentials: 'same-origin'
                                    })
                                    .then(res => res.json())
                                    .then(data => {
                                        resultsDiv.innerHTML = '';
                                        if (!data.results || data.results.length === 0) {
                                            resultsDiv.innerHTML = '<p>No results found.</p>';
                                        } else {
                                           
                                            data.results.forEach(book => {
                                                const div = document.createElement('div');
                                                div.classList.add('book-result');
                                                div.innerHTML = `
                                                    <h3>${book.title}</h3>
                                                    <p>Author: ${book.author}</p>
                                                    <p>Published: ${book.first_publish_year}</p>
                                                    ${book.cover ? `<img src="${book.cover}" alt="${book.title} cover">` : ''}
                                                    ${book.summary ? `<p>${book.summary}</p>` : ''}
                                                `;
                                                
                                                div.addEventListener('click', () => {
                                                    if(formType.value == "Review" && selectId.length >= 1)
                                                    {    
                                                        document.getElementById("error").innerHTML = "<p style='font-size: smaller;'>You can only select 1 book at a time to review</p>";
                                                    }
                                                    else
                                                    {
                                                        selected = div.cloneNode(true);
                                                        selectedDiv.append(selected);
                                                        selectId.push({title: book.title, author: book.author, cover: book.cover});
                                                        div.classList.toggle('selected');
                                                        hiddenSendSelect.value = JSON.stringify(selectId);
                                                    }
                                                    
                                                    selected.addEventListener('click', () => {
                                                        selected.remove();
                                                        const index = selectId.findIndex(added => added.title === book.title && added.author === book.author);
                                                        selectId.splice(index, 1);
                                                    });
                                                    
                                                });
                                                
                                                resultsDiv.appendChild(div);
                                                
                                            }); 
                                        }
                                    })
                                    .catch(err => {
                                        console.error(err);
                                        resultsDiv.innerHTML = '<p>Error fetching results.</p>';
                                    });    
                                });
                                
                            });
                        </script>
                        <form action="?command=addBook" method="post">
                            <input type="hidden" name="selectedBooks" id="send-select" value="">
                            <button class="button-login" type="submit"><b>Done</b></button>
                        </form>
                    </div>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>  
    </body>
</html>