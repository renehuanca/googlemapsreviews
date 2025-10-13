import './styles/settings.scss';

/**
 * Search for an element with the "tabs" id then fire the "tabs" function
 *
 * @param {jQuery} $ The jQuery object to be used in the function body
 */
(( $ ) => {

    // Función reutilizable para obtener las reseñas
    const fetchReviews = () => {
        const button = $('#updateReviewsButton');
        const apiUrl = button.data('api-url');

        if (!apiUrl) return;

        fetch(apiUrl)
            .then(res => res.json())
            .then(reviews => {
                if (!reviews || !reviews.total_searches_left) {
                    $('#updateNowTotal').text('0');
                    $('.card-update__error').html('<p>No results found.</p>');
                    return;
                }

                const { total_searches_left } = reviews;
                $('#updateNowTotal').text(total_searches_left);
                $('.card-update__error').empty();
            })
            .catch(err => {
                console.error(err);
                $('.card-update__error').html('<p>Your API key is not correct.</p>');
            });
    };

    $( () => {
        $('#tabs').tabs();

        $('#updateReviewsButton').click(fetchReviews);

        fetchReviews();
    });

})(jQuery);
