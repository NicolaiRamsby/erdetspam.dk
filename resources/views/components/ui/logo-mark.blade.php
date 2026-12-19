@use('App\Design\Palette')
{{--
    The mark: the bold question mark from Atkinson Hyperlegible, drawn as a shape so it looks the
    same where the font cannot load. public/favicon.svg is the same drawing; a test keeps them alike.
--}}
<svg {{ $attributes }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 44 44" aria-hidden="true" focusable="false">
    <circle cx="22" cy="22" r="22" fill="{{ Palette::hex('brand') }}"/>
    <path fill="#FFFFFF" d="M17.98 25.16V24.74Q18.05 23.08 18.51 22.03Q18.98 20.99 19.95 20.25Q20.92 19.5 22.45 18.77Q24.08 18.01 24.88 17.54Q25.68 17.08 25.68 16.21Q25.68 15.34 24.69 14.79Q23.7 14.23 22.03 14.23Q20.51 14.23 19.31 14.82Q18.12 15.41 17.66 16.73L12.91 14.99Q13.88 12.57 16.35 11.28Q18.81 10 22.24 10Q24.53 10 26.54 10.64Q28.55 11.28 29.82 12.58Q31.09 13.88 31.09 15.93Q31.09 18.22 29.82 19.49Q28.55 20.75 26.72 21.62Q25.16 22.35 24.32 22.97Q23.49 23.6 23.35 24.81L23.32 25.16ZM20.68 34Q19.29 34 18.31 32.99Q17.32 31.99 17.32 30.6Q17.32 29.18 18.31 28.21Q19.29 27.24 20.68 27.24Q22.1 27.24 23.08 28.21Q24.05 29.18 24.05 30.6Q24.05 31.99 23.08 32.99Q22.1 34 20.68 34Z"/>
</svg>
