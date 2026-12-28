<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C813 {
public static function f813($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l1 = __mul32($l1, 28);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l3 = (int)(($l1 !== 0));
$t0 = ($l1 === 0);
if ($t0) { break 2; }
do {
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$t2 = ((ord($__astroCompiler_M[$t1])) !== 36);
if ($t2) { break 1; }
C244::f244($l2, ($l0 + 4) & 0xFFFFFFFF);
$t3 = $l2; if ($t3 < 0 || $t3 + 8 > $__astroCompiler_N) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('P', $__astroCompiler_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroCompiler_N) __oob($t4);
__st64($__astroCompiler_M, $t4, $t5);
do {
$t6 = C662::f662(($l2 + 8) & 0xFFFFFFFF, 1083252);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l3 = 1;
break 4;
} while (false);
$t8 = C662::f662(($l2 + 8) & 0xFFFFFFFF, 1083264);
$t9 = $t8;
if ($t9) { break 3; }
} while (false);
$l0 = ($l0 + 28) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967268) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
