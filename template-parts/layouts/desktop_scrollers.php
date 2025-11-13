<?php
$mockups = $row_data['mockups'] ?? '';
$mobileMockup = $row_data['mobile_mockup'];
$mockupCount = 0;

if ($mockups) { ?>

    <section class="page-layout desktop-scrollers">
        <div class="devices-wrapper container">
            <?php
            foreach ($mockups as $mockupData) {
                $mockupCount++;
                $specialClasses = ($mockupCount == 2) ? 'large-item' : 'desktop';

                // --- Prepare desktop device ---
                $desktopDeviceArray = prepare_image_array(134, 300);
                $desktopDeviceImages = bb_generate_custom_responsive_images($desktopDeviceArray, [
                    'desktop' => ['size' => 450]
                ]);
                $desktopDevice = [
                    'src_1x' => $desktopDeviceImages['generated']['desktop']['jpg'] ?? '',
                    'webp_1x' => $desktopDeviceImages['generated']['desktop']['webp'] ?? '',
                    'width' => 300,
                    'height' => intval(300 * ($desktopDeviceArray['height'] / $desktopDeviceArray['width'])),
                    'alt' => $desktopDeviceArray['alt']
                ];

                $mobileDeviceArray = prepare_image_array(133, 150);
                $mobileDeviceImages = bb_generate_custom_responsive_images($mobileDeviceArray, [
                    'mobile' => ['size' => 150]
                ]);
                $mobileDevice = [
                    'src_1x' => $mobileDeviceImages['generated']['mobile']['jpg'] ?? '',
                    'webp_1x' => $mobileDeviceImages['generated']['mobile']['webp'] ?? '',
                    'width' => 150,
                    'height' => intval(150 * ($mobileDeviceArray['height'] / $mobileDeviceArray['width'])),
                    'alt' => $mobileDeviceArray['alt']
                ];

                $desktopMockupArray = prepare_image_array($mockupData['mockup']['ID'], 500);
                $desktopMockupImages = bb_generate_custom_responsive_images($desktopMockupArray, [
                    'desktop' => ['size' => 500]
                ]);
                $desktopMockup = [
                    'src_1x' => $desktopMockupImages['generated']['desktop']['jpg'] ?? '',
                    'webp_1x' => $desktopMockupImages['generated']['desktop']['webp'] ?? '',
                    'width' => 300,
                    'height' => intval(300 * ($desktopMockupArray['height'] / $desktopMockupArray['width'])),
                    'alt' => $desktopMockupArray['alt']
                ];

                $mobileMockupArray = prepare_image_array($mobileMockup['ID'], 150);
                $mobileMockupImages = bb_generate_custom_responsive_images($mobileMockupArray, [
                    'mobile' => ['size' => 150]
                ]);
                $mobileMockupData = [
                    'src_1x' => $mobileMockupImages['generated']['mobile']['jpg'] ?? '',
                    'webp_1x' => $mobileMockupImages['generated']['mobile']['webp'] ?? '',
                    'width' => 150,
                    'height' => intval(150 * ($mobileMockupArray['height'] / $mobileMockupArray['width'])),
                    'alt' => $mobileMockupArray['alt']
                ];
                ?>
                
                <div class="block-column <?= $specialClasses ?>">
                    <div class="device-image-wrapper">
                        <!-- Desktop Device Image --> 
                        <?php if (!empty($desktopDevice['src_1x'])) { ?>
                            <img class="device"
                                src="<?= esc_url($desktopDevice['src_1x']); ?>"
                                srcset="<?= esc_url($desktopDevice['webp_1x']); ?> 1x, <?= esc_url($desktopDevice['webp_1x']); ?> 2x, <?= esc_url($desktopDevice['src_1x']); ?> 1x, <?= esc_url($desktopDevice['src_1x']); ?> 2x"
                                alt="<?= esc_attr($desktopDevice['alt']); ?>"
                                width="<?= esc_attr($desktopDevice['width']); ?>"
                                height="<?= esc_attr($desktopDevice['height']); ?>">
                        <?php } ?>

                        <!-- Desktop Mockup -->
                        <img class="parallax-image"
                            src="<?= esc_url($desktopMockup['src_1x']); ?>"
                            srcset="<?= esc_url($desktopMockup['webp_1x']); ?> 1x, <?= esc_url($desktopMockup['webp_1x']); ?> 2x, <?= esc_url($desktopMockup['src_1x']); ?> 1x, <?= esc_url($desktopMockup['src_1x']); ?> 2x"
                            width="<?= esc_attr($desktopMockup['width']); ?>"
                            height="<?= esc_attr($desktopMockup['height']); ?>"
                            alt="<?= esc_attr($desktopMockup['alt']); ?>">
                    </div>

                    <?php if ($mockupCount === 2) { ?>
                        <div class="device-image-wrapper mobile mobile-wrapper">
                            <!-- Mobile Device -->
                            <?php if (!empty($mobileDevice['src_1x'])) { ?>
                                <img class="device mobile-device"
                                    src="<?= esc_url($mobileDevice['src_1x']); ?>"
                                    srcset="<?= esc_url($mobileDevice['webp_1x']); ?> 1x, <?= esc_url($mobileDevice['webp_1x']); ?> 2x, <?= esc_url($mobileDevice['src_1x']); ?> 1x, <?= esc_url($mobileDevice['src_1x']); ?> 2x"
                                    alt="<?= esc_attr($mobileDevice['alt']); ?>"
                                    width="<?= esc_attr($mobileDevice['width']); ?>"
                                    height="<?= esc_attr($mobileDevice['height']); ?>">
                            <?php } ?>

                            <!-- Mobile Mockup -->
                            <img class="parallax-image mobile mobile-parallax"
                                src="<?= esc_url($mobileMockupData['src_1x']); ?>"
                                srcset="<?= esc_url($mobileMockupData['webp_1x']); ?> 1x, <?= esc_url($mobileMockupData['webp_1x']); ?> 2x, <?= esc_url($mobileMockupData['src_1x']); ?> 1x, <?= esc_url($mobileMockupData['src_1x']); ?> 2x"
                                width="<?= esc_attr($mobileMockupData['width']); ?>"
                                height="<?= esc_attr($mobileMockupData['height']); ?>"
                                alt="<?= esc_attr($mobileMockupData['alt']); ?>">
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </section>
<?php } ?>
