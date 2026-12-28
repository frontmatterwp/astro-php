<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7005 {
public static function f7005($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l2 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
C6914::f6914(($l2 + 4) & 0xFFFFFFFF, 1173225, 31);
$t0 = C6881::f6881(($l2 + 4) & 0xFFFFFFFF);
$t1 = C6877::f6877($t0, $l0, $l1);
$l1 = $t1;
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
