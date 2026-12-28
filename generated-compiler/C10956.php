<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C10956 {
public static function f10956($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t0 = ($l3 === 0);
if ($t0) { break 2; }
C11612::f11612(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
do {
do {
do {
$t1 = $l4 + 8; if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l5 = ord($__astroCompiler_M[$t1]);
$t2 = ($l5 === 255);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 4; } elseif ($t3 === 2) { break 2; } elseif ($t3 === 3) { break 3; } else { break 1; }
} while (false);
$t4 = $l4 + 12; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$t5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t6 = C11821::f11821();
$t7 = $t6 + 8; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (__indirect(unpack('V', $__astroCompiler_M, $t7)[1], 'I32->I32'))($t5);
$t9 = $t8;
if ($t9) { break 7; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
break 5;
} while (false);
$t10 = $l4 + 12; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$t11 = (unpack('V', $__astroCompiler_M, $t10)[1]) + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) === 35);
if ($t12) { break 7; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
break 4;
} while (false);
$t13 = $l4 + 12; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = (unpack('V', $__astroCompiler_M, $t13)[1]) + 16; if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = ((ord($__astroCompiler_M[$t14])) === 35);
if ($t15) { break 6; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
break 3;
} while (false);
$t16 = $l4 + 9; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = ((ord($__astroCompiler_M[$t16])) === 35);
if ($t17) { break 5; }
$l3 = ($l4 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l5 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l5;
if ($t19) { break 2; }
$l3 = 1220148;
} while (false);
$t20 = $l3; if ($t20 < 0 || $t20 + 8 > $__astroCompiler_N) __oob($t20);
$t21 = $l0; $t22 = unpack('P', $__astroCompiler_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroCompiler_N) __oob($t21);
__st64($__astroCompiler_M, $t21, $t22);
break 6;
} while (false);
do {
$t23 = ($l3 < $l5);
if ($t23) { break 1; }
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
$l3 = ($l3 - $l5) & 0xFFFFFFFF;
continue 4;
} while (false);
C11770::f11770($l5, $l3, $l3, 1220156);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = $l4 + 8; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) === 255);
if ($t25) { continue 2; }
} while (false);
C9493::f9493(($l4 + 8) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0; $t27 = 255; if ($t26 < 0 || $t26 + 1 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255);
} while (false);
$__astroCompiler_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
