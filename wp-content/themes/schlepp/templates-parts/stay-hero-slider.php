<?php $images = get_field('stay_hero_gallery'); 
    if( $images ): ?>
        
        <div class="slide-show-container">
            <ul class="slide-show">
                <?php foreach( $images as $key => $image ): ?>
                    <li>
                        <div>
                        <?php
                        if( !empty( $image ) ): ?>
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" />
                        <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
                
            </ul>
        </div>
<?php endif; ?>