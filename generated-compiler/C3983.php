<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3983 {
public static function f3983($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 206; $t1 = 0; if ($t0 < 0 || $t0 + 2 > $__astroCompiler_N) __oob($t0);
$__astroCompiler_M[$t0] = chr($t1 & 255); $__astroCompiler_M[$t0 + 1] = chr(($t1 >> 8) & 255);
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l1 = unpack('V', $__astroCompiler_M, $t2)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l2 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ((($l1 - $l2) & 0xFFFFFFFF) > 1);
if ($t4) { break 1; }
$t5 = C3992::f3992($l0);
$s0 = $t5;
return $s0;
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$l2 = ($l2 + ((int)(((ord($__astroCompiler_M[$t6])) === 32)))) & 0xFFFFFFFF;
$t7 = $l0 + 56; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = ord($__astroCompiler_M[$t9]);
$t10 = $l0 + 48; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = $l0 + 64; $t12 = ($l2 - (unpack('V', $__astroCompiler_M, $t10)[1])) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = (($l3 << (2 & 31)) & 0xFFFFFFFF) + 1133504; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (__indirect(unpack('V', $__astroCompiler_M, $t13)[1], 'I32->I32'))($l0);
$l2 = $t14;
$t15 = (($l2 & 255) === 2);
if ($t15) { continue 1; }
break;
}
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
