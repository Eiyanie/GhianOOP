document.addEventListener('DOMContentLoaded', () => {
    const carousel = document.getElementById('book-carousel');
    const prevBtn = document.getElementById('prev-btn');
    const nextBtn = document.getElementById('next-btn');

    // --- Carousel Navigation Logic (Unchanged) ---
    const scrollDistance = 200; 

    if (prevBtn && carousel) {
        prevBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: -scrollDistance, behavior: 'smooth' });
        });
    }

    if (nextBtn && carousel) {
        nextBtn.addEventListener('click', () => {
            carousel.scrollBy({ left: scrollDistance, behavior: 'smooth' });
        });
    }

    // --- Modal Logic (Updated/Combined) ---
    const modal = document.getElementById('book-modal');
    const modalContentContainer = document.getElementById('modal-body-content');
    const closeBtn = document.querySelector('.close-btn');

    // Function to close the modal (made global so it can be called from onclick="closeModal()")
    window.closeModal = () => {
        modal.style.display = 'none';
        modalContentContainer.innerHTML = ''; // Clear content
        window.location.reload(); // Reload dashboard to update stats/cards
    };

    // Close modal on X click
    closeBtn.addEventListener('click', window.closeModal);

    // Close modal if user clicks outside of it
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            window.closeModal();
        }
    });

    // --- Helper function to handle AJAX form submission (for Add/Edit) ---
    function handleFormSubmission(e) {
        e.preventDefault(); 
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('.btn-primary');
        const originalSubmitText = submitBtn.textContent;
        
        // Indicate loading status
        submitBtn.textContent = 'Saving...';
        submitBtn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            if (text.startsWith("SUCCESS:")) {
                // Success: close modal and reload page
                alert('Success! ' + text.substring(8)); 
                window.closeModal();
            } else {
                // Error/Validation Failure: The server returned the HTML form with the error message
                modalContentContainer.innerHTML = text;
                
                // Re-attach the submit handler to the newly rendered form
                const newForm = document.getElementById('add-book-form') || document.getElementById('edit-book-form');
                if (newForm) {
                    newForm.addEventListener('submit', handleFormSubmission);
                }
            }
        })
        .catch(error => {
            alert(`Network error during submission: ${error.message}`);
            window.closeModal();
        });
    }

    // --- Event listener for the CARDS (Book Details Modal - Existing Logic) ---
    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('click', function() {
            const bookId = this.dataset.bookId;
            const url = `book_details.php?id=${bookId}`; 

            fetch(url)
                .then(response => response.text())
                .then(html => {
                    modalContentContainer.innerHTML = html;
                    modal.style.display = 'flex';
                    
                    // Attach event listener for the book details form (if loaded)
                    const detailsForm = document.getElementById('book-details-form');
                    if (detailsForm) {
                        detailsForm.addEventListener('submit', handleFormSubmission);
                        
                        // Delete Button Click (Needs to be re-attached after modal content is loaded)
                        const deleteBtn = document.getElementById('delete-book-btn');
                        if (deleteBtn) {
                            deleteBtn.addEventListener('click', function() {
                                if (confirm("Are you sure you want to permanently delete this book? This cannot be undone.")) {
                                    const bookId = this.dataset.id;
                                    const formData = new FormData();
                                    formData.append('id', bookId);
                                    formData.append('action', 'delete');

                                    fetch('book_details.php', {
                                        method: 'POST',
                                        body: formData
                                    })
                                    .then(response => response.text())
                                    .then(data => {
                                        if (data.startsWith("SUCCESS:")) {
                                            alert('Book deleted successfully!');
                                            window.closeModal(); 
                                        } else {
                                            alert(`❌ Error: ${data}`);
                                        }
                                    })
                                    .catch(error => {
                                        alert(`❌ Network Error: ${error.message}`);
                                    });
                                }
                            });
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading book details:', error);
                    alert('Could not load book details.');
                });
        });
    });

    // --- NEW: Event listener for ADD BOOK button ---
    const addBookTrigger = document.getElementById('add-book-trigger');

    if (addBookTrigger) {
        addBookTrigger.addEventListener('click', (e) => {
            e.preventDefault(); 

            fetch('add_book.php')
                .then(response => response.text())
                .then(html => {
                    modalContentContainer.innerHTML = html;
                    modal.style.display = 'flex'; 

                    // Attach the submit handler to the loaded form
                    const form = document.getElementById('add-book-form');
                    if (form) {
                        form.addEventListener('submit', handleFormSubmission);
                    }
                })
                .catch(error => {
                    modalContentContainer.innerHTML = `<p class="error">Error loading form: ${error.message}</p>`;
                    modal.style.display = 'flex';
                });
        });
    }

});