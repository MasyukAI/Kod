<form class="max-w-sm mx-auto mt-0.5"
      autocomplete="off"
      autocorrect="off"
      spellcheck="false"
      placeholder="enter kod"
      enterkeyhint="go"
      aria-label="kod"
      aria-autocomplete="both"
      aria-expanded="false"
      aria-haspopup="false">
    <div class="flex mb-2 space-x-2 rtl:space-x-reverse">
        <div>
            <label for="code-1" class="sr-only">First code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-next="code-2" id="code-1" autofocus
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 0)" x-ref="code1">
            <span class="password-indicator"></span>
        </div>
        <div>
            <label for="code-2" class="sr-only">Second code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-prev="code-1"
                   data-focus-input-next="code-3" id="code-2"
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 1)" x-ref="code2">
            <span class="password-indicator"></span>
        </div>
        <div>
            <label for="code-3" class="sr-only">Third code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-prev="code-2"
                   data-focus-input-next="code-4" id="code-3"
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 2)" x-ref="code3">
            <span class="password-indicator"></span>
        </div>
        <div>
            <label for="code-4" class="sr-only">Fourth code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-prev="code-3"
                   data-focus-input-next="code-5" id="code-4"
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 3)" x-ref="code4">
            <span class="password-indicator"></span>
        </div>
        <div>
            <label for="code-5" class="sr-only">Fifth code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-prev="code-4"
                   data-focus-input-next="code-6" id="code-5"
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 4)" x-ref="code5">
            <span class="password-indicator"></span>
        </div>
        <div>
            <label for="code-6" class="sr-only">Sixth code</label>
            <input type="password" maxlength="1" data-focus-input-init data-focus-input-prev="code-5" id="code-6"
                   class="block w-12 h-12 py-3 text-sm font-extrabold text-center text-gray-900 bg-[#202124] hover:bg-[#303134] hover:bg-[#303134] focus:bg-[#303134] border border-gray-300 rounded-full dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white focus-visible:outline-none"
                   required x-on:input="maskInput($event, 5)" x-ref="code6">
            <span class="password-indicator"></span>
        </div>
    </div>
    <p id="helper-text-explanation" class="mt-2 text-sm text-gray-500 dark:text-gray-400">Please enter the PIN</p>
</form>
