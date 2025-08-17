<div class="relative w-full lg:mx-auto lg:max-w-sm">
    <select id="{{ $name }}" name="{{ $name }}"
        class="@error($name) border-red-400 @else border-gray-300/60 @enderror w-full appearance-none rounded-full border bg-transparent text-dark text-gray-500/80 p-3 pr-10 placeholder-gray-500/80 outline-hidden">
        <option value="" disabled selected>{{ $placeholder }}</option>
        @foreach ($options as $value => $text)
            <option class="cursor-pointer" value="{{ $value }}">{{ $text }}</option>
        @endforeach
    </select>
    <span class="absolute right-0 pointer-events-none top-0 flex h-full w-12 items-center justify-center">
        <svg width="30" height="30" fill="#6a7282" viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg">
            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
            <g id="SVGRepo_iconCarrier">
                <path d="M759.2 419.8L697.4 358 512 543.4 326.6 358l-61.8 61.8L512 667z"></path>
            </g>
        </svg>
    </span>

    <span id="{{$wrongName}}" class="@error($name) flex @else hidden @enderror pointer-events-none absolute right-5 text-red-400  top-0 h-full w-12 items-center justify-center text-red">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M7.95162 5.20606H7.97586C8.10692 5.20606 8.2001 5.29925 8.2001 5.4303C8.2001 5.55205 8.09213 5.65454 7.97586 5.65454H7.95162C7.82056 5.65454 7.72738 5.56136 7.72738 5.4303C7.72738 5.30856 7.83535 5.20606 7.95162 5.20606Z"
                fill="currentColor" stroke="currentColor" stroke-width="0.666667" />
            <path
                d="M7.75179 7.34545C7.75179 7.2237 7.85977 7.12121 7.97603 7.12121C8.11683 7.12121 8.20028 7.22399 8.20028 7.32121V11.0788C8.20028 11.2005 8.0923 11.303 7.97603 11.303C7.85429 11.303 7.75179 11.195 7.75179 11.0788V7.34545Z"
                fill="currentColor" stroke="currentColor" stroke-width="0.666667" />
            <path
                d="M7.97583 0.678787C3.92734 0.678787 0.630371 3.95151 0.630371 8C0.630371 12.0485 3.92734 15.3455 7.97583 15.3455C12.0243 15.3455 15.297 12.0485 15.297 8C15.297 3.95151 12.0243 0.678787 7.97583 0.678787ZM7.97583 14.2545C4.5334 14.2545 1.72128 11.4424 1.72128 8C1.72128 4.55758 4.5334 1.74545 7.97583 1.74545C11.4183 1.74545 14.2061 4.55758 14.2061 8C14.2061 11.4424 11.4183 14.2545 7.97583 14.2545Z"
                fill="currentColor" />
        </svg>
    </span>
    <span id="{{$correctName}}" class="hidden absolute right-5 pointer-events-none text-green-400  top-0 h-full w-12 items-center justify-center text-red">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M0.783284 8C0.783284 4.00909 4.00905 0.78333 7.99995 0.78333C11.9923 0.78333 15.2416 4.01052 15.2416 8C15.2416 11.9909 11.9909 15.2417 7.99995 15.2417C4.01048 15.2417 0.783284 11.9923 0.783284 8ZM1.24162 8C1.24162 11.7324 4.26417 14.7833 7.99995 14.7833C11.7332 14.7833 14.7833 11.7349 14.7833 8.025C14.7833 4.2909 11.734 1.24166 7.99995 1.24166C4.26586 1.24166 1.24162 4.2659 1.24162 8Z"
              fill="currentColor" stroke="currentColor" stroke-width="0.666667" />
            <path
              d="M6.9415 8.81289L7.17419 9.04128L7.40767 8.81369L10.376 5.92016C10.4727 5.83831 10.6189 5.84031 10.7143 5.9357C10.8085 6.0299 10.8091 6.16764 10.7161 6.26242L7.49399 9.35968L7.49395 9.35964L7.48929 9.3643C7.40589 9.4477 7.29254 9.49166 7.17499 9.49166C7.05744 9.49166 6.94409 9.4477 6.86069 9.3643L6.86072 9.36427L6.85692 9.36058L5.26737 7.8207C5.17332 7.7082 5.18307 7.57053 5.25446 7.49223C5.37013 7.39567 5.51234 7.40876 5.58929 7.4857L5.5915 7.48789L6.9415 8.81289Z"
              fill="currentColor" stroke="currentColor" stroke-width="0.666667" />
          </svg>
    </span>

</div>
