


document.addEventListener('DOMContentLoaded', () => {
    const itemsPerPage = 9; 
    let currentPage = 1;
    const destinations = Array.from(document.querySelectorAll('.destination'));
    const totalPages = Math.ceil(destinations.length / itemsPerPage);
    const popularSection = document.querySelector('.popular-destination');

    function showPage(page) {
        
        destinations.forEach((item, index) => {
            item.style.display = (index >= (page - 1) * itemsPerPage && index < page * itemsPerPage) ? 'block' : 'none';
        });

     
        if (page === 1) {
            popularSection.removeAttribute('hidden');
        } else {
            popularSection.setAttribute('hidden', true);
        }

        document.getElementById('prevPage').disabled = page === 1;
        document.getElementById('nextPage').disabled = page === totalPages;
        document.getElementById('pageNumbers').innerHTML = `Page ${page} sur ${totalPages}`;

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.getElementById('prevPage').addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            showPage(currentPage);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    document.getElementById('nextPage').addEventListener('click', () => {
        if (currentPage < totalPages) {
            currentPage++;
            showPage(currentPage);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    showPage(currentPage);
});







document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const noMatches = document.getElementById('noMatches');

    searchInput.addEventListener('input', () => {
        const searchText = searchInput.value.toLowerCase();
        const destinations = document.querySelectorAll('.destination');
        let hasMatch = false;

        destinations.forEach(destination => {
            const title = destination.querySelector('h3').textContent.toLowerCase();
           // const description = destination.querySelector('p').textContent.toLowerCase();
            if (title.includes(searchText)) {
                destination.style.display = 'block';
                hasMatch = true;
            } else {
                destination.style.display = 'none';
            }
        });

        if (hasMatch) {
            noMatches.style.display = 'none';
        } else {
            noMatches.style.display = 'block';
        }
    });
});

//|| description.includes(searchText)




document.addEventListener('DOMContentLoaded', () => {
    const categoryFilter = document.getElementById('categoryFilter');
    
    categoryFilter.addEventListener('change', () => {
        const selectedCategory = categoryFilter.value;
        const destinations = document.querySelectorAll('.destination');

        destinations.forEach(destination => {
            const category = destination.getAttribute('data-category');
            if (selectedCategory === '' || selectedCategory === category) {
                destination.style.display = 'block';
            } else {
                destination.style.display = 'none';
            }
        });
     
        // Réinitialiser la pagination après un filtrage
        currentPage = 1;
        showPage(currentPage);
    });
});



document.addEventListener('DOMContentLoaded', function() {
    
    const optionFilter = document.querySelector('.option-filter');

  
    const checkSticky = () => {
        if (window.scrollY >= optionFilter.offsetTop) {
            
            optionFilter.classList.add('is-sticky');
        } else {
            
            optionFilter.classList.remove('is-sticky');
        }
    };

   
    window.addEventListener('scroll', checkSticky);
});



document.addEventListener('DOMContentLoaded', () => {
    const budgetFilter = document.getElementById('budget-filter')
    const destinations = document.querySelectorAll('.destination');

    budgetFilter.addEventListener('change', () => {
        const selectedBudget = budgetFilter.value;

        destinations.forEach(destination => {
            const budget = destination.getAttribute('data-budget');

            if (selectedBudget === "Budget" || budget === selectedBudget) {
                destination.style.display = 'block';
            } else {
                destination.style.display = 'none';
            }
        });

        // Réinitialiser la pagination après le filtrage
        currentPage = 1;
        showPage(currentPage);
    });
});




document.addEventListener('DOMContentLoaded', () => {
    const periodFilter = document.getElementById('period-filter'); // Sélectionner le filtre de période
    const destinations = document.querySelectorAll('.destination');

    periodFilter.addEventListener('change', () => {
        const selectedPeriod = periodFilter.value;

        destinations.forEach(destination => {
            const period = destination.getAttribute('data-period');

            if (selectedPeriod === "Période de visite" || period === selectedPeriod) {
                destination.style.display = 'block';
            } else {
                destination.style.display = 'none';
            }
        });

        // Réinitialiser la pagination après le filtrage
        currentPage = 1;
        showPage(currentPage);
    });
});