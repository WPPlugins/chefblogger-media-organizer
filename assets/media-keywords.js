( function ( wp, _ ) {
	var KeywordFilter = wp.media.view.AttachmentFilters.extend( {
		id: 'chwpcmo-attachment-keyword-filters',

		createFilters: function () {
			this.filters = {
				all: {
					text: chwpcmoMediaKeywords.allLabel,
					props: { chwpcmo_media_keyword: null }
				}
			};

			_.each( chwpcmoMediaKeywords.terms, function ( term ) {
				this.filters[ 'keyword:' + term.slug ] = {
					text: term.name,
					props: { chwpcmo_media_keyword: term.slug }
				};
			}, this );
		}
	} );

	var KeywordFilterContainer = wp.media.View.extend( {
		tagName: 'div',
		className: 'media-filter-container keyword-filter',

		initialize: function () {
			this.views.add( [
				new wp.media.view.Label( {
					value: chwpcmoMediaKeywords.label,
					attributes: { for: 'chwpcmo-attachment-keyword-filters' }
				} ),
				new KeywordFilter( {
					controller: this.options.controller,
					model: this.options.model
				} )
			] );
		}
	} );

	wp.media.view.AttachmentsBrowser = wp.media.view.AttachmentsBrowser.extend( {
		createToolbar: function () {
			wp.media.view.AttachmentsBrowser.__super__.createToolbar.apply( this, arguments );

			if ( ! this.controller.isModeActive( 'grid' ) ) {
				return;
			}

			this.toolbar.set( 'keywordFilters', new KeywordFilterContainer( {
				controller: this.controller,
				model: this.collection.props,
				priority: -72
			} ).render() );
		}
	} );
} )( wp, _ );
