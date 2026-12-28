<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C8962 {
public static function f8962($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
C10018::f10018(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = __mul32((unpack('V', $__astroCompiler_M, $t0)[1]), 12);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = $l2;
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$l2 = ($l3 + 4294967284) & 0xFFFFFFFF;
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l0 = ($l0 + 12) & 0xFFFFFFFF;
$t4 = ($l4 !== 2147483651);
if ($t4) { continue 1; }
break;
}
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return (int)(($l3 !== 0));
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
