<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11547 {
public static function f11547() {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l0 = 0;
$l0 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l0;
C11548::f11548(($l0 + 4) & 0xFFFFFFFF, ($l0 + 15) & 0xFFFFFFFF, 1234580, 133);
C9493::f9493(($l0 + 4) & 0xFFFFFFFF);
C11543::f11543();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
