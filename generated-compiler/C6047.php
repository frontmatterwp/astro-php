<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6047 {
public static function f6047($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
$t0 = $l4; $t1 = __mul64(($l3 & 255), $l2); if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
__st64($__astroCompiler_M, $t0, $t1);
$t2 = $l4 + 8; $t3 = 32; if ($t2 < 0 || $t2 + 8 > $__astroCompiler_N) __oob($t2);
__st64($__astroCompiler_M, $t2, $t3);
$t4 = C6087::f6087($l4, ($l4 + 8) & 0xFFFFFFFF);
$l9 = $t4;
C5972::f5972(($l4 + 20) & 0xFFFFFFFF, (__ltu64($l9, 4294967296)) ? (($l9 & 0xFFFFFFFF)) : 4294967295);
$l5 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l7 = ord($__astroCompiler_M[$t6]);
$l6 = (($l7 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l8 = ($l5 + $l3) & 0xFFFFFFFF;
$t7 = (($l8 & 255) > 31);
if ($t7) { break 2; }
$l5 = $l8;
break 3;
} while (false);
do {
$t8 = (($l5 & 255) === 0);
if ($t8) { break 1; }
C5973::f5973(($l4 + 20) & 0xFFFFFFFF, $l6);
} while (false);
C6060::f6060($l0, ($l4 + 20) & 0xFFFFFFFF);
$__astroCompiler_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
C5973::f5973(($l4 + 20) & 0xFFFFFFFF, $l6);
$l6 = $l7 >> (((0 - $l5) & 0xFFFFFFFF) & 31);
$l5 = ($l8 + 4294967264) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
