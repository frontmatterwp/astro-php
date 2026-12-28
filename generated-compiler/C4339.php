<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4339 {
public static function f4339($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = C3702::f3702(1120801, 22);
$l3 = $t0;
C3659::f3659(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, 1120823, 40);
$t1 = C3692::f3692($l3, ($l2 + 8) & 0xFFFFFFFF);
$t2 = C6882::f6882($t1, 1120863, 87);
$l1 = $t2;
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
