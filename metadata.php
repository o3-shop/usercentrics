<?php

declare(strict_types=1);

use OxidEsales\Eshop\Core\ViewConfig;
use OxidEsales\Eshop\Core\ViewHelper\JavaScriptRenderer;
use OxidProfessionalServices\Usercentrics\Core\ViewConfig as UsercentricsViewConfig;
use OxidProfessionalServices\Usercentrics\Core\ScriptRenderer;
use OxidProfessionalServices\Usercentrics\Service\Integration\Pattern;

$sMetadataVersion = '2.1';
$aModule = [
    'id' => 'oxps_usercentrics',
    'title' => 'O3-Shop Cookie Management powered by usercentrics',
    'description' => [
        'de' => 'Die Usercentrics Consent Management Platform (CMP) ermöglicht Ihnen, Ihre Marketing- und Datenstrategie
                 mit rechtlichen Anforderungen in Einklang zu bringen.</p>
                 <h2>Registrieren Sie sich deshalb jetzt bei Usercentrics</h2>  
                 <form target="_blank" method="GET" action="https://usercentrics.com/de/preise/">
                     <input style="background: #0A2; color: #fff; font-weight: bold;" type="submit" value="Jetzt registrieren">
                     <p>
                         Sollte ein anderer Mitarbeiter in Ihrem Unternehmen die Registrierung durchführen, können Sie diesen Link weitergeben: https://usercentrics.com/de/preise/
                     </p>
                 </form>
                 ',
        'en' => 'The Usercentrics Consent Management Platform (CMP) enables you to harmonize your marketing and data 
                 strategy with legal requirements.</p>
                 <h2>Register now for Usercentrics</h2>  
                 <form target="_blank" method="GET" action="https://usercentrics.com/pricing/">               
                     <input style="background: #0A2; color: #fff; font-weight: bold;" type="submit" value="Register Now">
                     <p>
                         If another employee in your company registers, you can forward this link to them: https://usercentrics.com/pricing/
                     </p>
                 </form>
                 '
    ],
    'thumbnail' => 'logo.png',
    'version' => '1.2.3',
    'author' => 'O3-Shop',
    'events' => [],

    'templates' => [],

    'blocks' => [
        [
            'template' => 'layout/base.tpl',
            'block' => 'base_js',
            'file' => 'src/views/blocks/base_js.tpl'
        ],
        [
            'template' => 'layout/base.tpl',
            'block' => 'head_meta_description',
            'file' => 'src/views/blocks/head_meta_description.tpl'
        ],
    ],

    'settings' => [
        [
            'group' => 'usercentrics_main',
            'name' => 'usercentricsId',
            'type' => 'str',
            'value' => ''
        ],
        [
            'group' => 'usercentrics_advanced',
            'name'  => 'smartDataProtectorActive',
            'type'  => 'bool',
            'value' => true
        ],
        [
            'group' => 'usercentrics_advanced',
            'name' => 'smartDataProtectorDeactivateBlocking',
            'type' => 'str',
            'value' => ''
        ],
        [
            'group' => 'usercentrics_advanced',
            'name' => 'usercentricsMode',
            'type' => 'select',
            'value' => Pattern\CmpV2::VERSION_NAME,
            'constraints' =>
                Pattern\CmpV1::VERSION_NAME . '|' .
                Pattern\CmpV2::VERSION_NAME . '|' .
                Pattern\CmpV2Legacy::VERSION_NAME . '|' .
                Pattern\CmpV2Tcf::VERSION_NAME . '|' .
                Pattern\CmpV2TcfLegacy::VERSION_NAME . '|' .
                Pattern\Custom::VERSION_NAME
        ],
        [
            'group' => '',
            'name'  => 'developmentAutomaticConsent',
            'type'  => 'bool',
            'value' => false
        ],
    ],

    'controllers' => [],

    'extend' => [
        JavaScriptRenderer::class => ScriptRenderer::class,
        ViewConfig::class => UsercentricsViewConfig::class
    ]
];
