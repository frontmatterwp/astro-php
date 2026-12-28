<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4462 {
public static function f4462($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroCompiler_N) __oob($t0);
$t1 = (((((unpack('P', $__astroCompiler_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 31);
if ($t1) { break 1; }
C4082::f4082(($l3 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 544; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = $l3 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = C3672::f3672(unpack('V', $__astroCompiler_M, $t2)[1], unpack('V', $__astroCompiler_M, $t3)[1], unpack('V', $__astroCompiler_M, $t4)[1], ($l3 + 16) & 0xFFFFFFFF);
$l4 = $t5;
$l5 = 1;
$t6 = $l1 + 296; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = ((ord($__astroCompiler_M[$t6])) !== 101);
if ($t7) { break 2; }
C4394::f4394($l3, $l1, $l2, 0, $l4);
$t8 = $l3 + 4; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l4 = unpack('V', $__astroCompiler_M, $t8)[1];
do {
do {
$t9 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10 === 0) { break 4; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } else { break 4; }
} while (false);
$l5 = 2;
break 3;
} while (false);
C11769::f11769(1115693, 177, 1115784);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 8 > $__astroCompiler_N) __oob($t11);
$l6 = unpack('P', $__astroCompiler_M, $t11)[1];
$l4 = ($l6 & 0xFFFFFFFF);
$l2 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t12 = C4114::f4114($l4, $l2, 1115800, 4);
C3573::f3573(($l1 + 320) & 0xFFFFFFFF, $t12);
C3604::f3604($l1);
$l5 = 1;
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = C3674::f3674(unpack('V', $__astroCompiler_M, $t13)[1], $l4, $l2, 1115800, 4);
$l4 = $t14;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l5; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
