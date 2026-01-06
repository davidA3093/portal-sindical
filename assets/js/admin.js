/**
 * Portal Sindical - JavaScript para Admin
 * 
 * @package Portal_Sindical
 * @version 1.0.0
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        initMediaUploader();
        enhanceMetaBoxes();
    });
    
    /**
     * Inicializar Media Uploader para PDFs
     */
    function initMediaUploader() {
        let mediaUploader;
        
        // Para Comunicados
        $('#upload_pdf_button').on('click', function(e) {
            e.preventDefault();
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: 'Seleccionar PDF',
                button: {
                    text: 'Usar este archivo'
                },
                library: {
                    type: 'application/pdf'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                const attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#archivo_pdf').val(attachment.url);
            });
            
            mediaUploader.open();
        });
        
        // Para Estatutos
        $('#upload_estatuto_pdf_button').on('click', function(e) {
            e.preventDefault();
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: 'Seleccionar PDF',
                button: {
                    text: 'Usar este archivo'
                },
                library: {
                    type: 'application/pdf'
                },
                multiple: false
            });
            
            mediaUploader.on('select', function() {
                const attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#archivo_estatuto_pdf').val(attachment.url);
            });
            
            mediaUploader.open();
        });
    }
    
    /**
     * Mejorar meta boxes con estilos
     */
    function enhanceMetaBoxes() {
        // Agregar estilos a los meta boxes
        const style = `
            <style>
                #comunicado_details .inside,
                #estatuto_details .inside {
                    padding: 1.5rem;
                }
                #comunicado_details label,
                #estatuto_details label {
                    display: block;
                    margin-bottom: 0.5rem;
                    font-weight: 600;
                    color: #1d2327;
                }
                #comunicado_details input[type="text"],
                #comunicado_details input[type="date"],
                #comunicado_details input[type="url"],
                #estatuto_details input[type="text"],
                #estatuto_details input[type="date"],
                #estatuto_details input[type="url"],
                #estatuto_details select {
                    padding: 0.5rem;
                    border: 1px solid #ddd;
                    border-radius: 4px;
                }
                #comunicado_details input[type="text"]:focus,
                #comunicado_details input[type="date"]:focus,
                #comunicado_details input[type="url"]:focus,
                #estatuto_details input[type="text"]:focus,
                #estatuto_details input[type="date"]:focus,
                #estatuto_details input[type="url"]:focus,
                #estatuto_details select:focus {
                    border-color: #003D7A;
                    outline: none;
                    box-shadow: 0 0 0 1px #003D7A;
                }
                .button {
                    margin-top: 0.5rem;
                }
            </style>
        `;
        $('head').append(style);
    }
    
})(jQuery);
