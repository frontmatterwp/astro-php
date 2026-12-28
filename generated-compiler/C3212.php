<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C3212 {
public static function f3212($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
C5931::f5931(($l3 + 24) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$l4 = ($l0 + 56) & 0xFFFFFFFF;
$t0 = $l3 + 24; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l5 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3 + 28; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l6 = ($l5 + (((unpack('V', $__astroCompiler_M, $t1)[1]) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l1 = $l5;
$t2 = ($l1 === $l6);
if ($t2) { break 2; }
$l5 = ($l1 + 8) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$t4 = ((ord($__astroCompiler_M[$t3])) !== 64);
if ($t4) { continue 1; }
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$l1 = unpack('V', $__astroCompiler_M, $t5)[1];
$l7 = ($l1 + 8) & 0xFFFFFFFF;
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t6)[1]) === 0);
if ($t7) { continue 1; }
do {
$t8 = $l1 + 32; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l8 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l1 + 36; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = C716::f716($l8, $l1, 1110340, 17);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = C716::f716($l8, $l1, 1110357, 25);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = C716::f716($l8, $l1, 1110382, 24);
$t15 = $t14;
if ($t15) { break 1; }
$t16 = C716::f716($l8, $l1, 1110406, 28);
$t17 = ($t16 === 0);
if ($t17) { continue 2; }
} while (false);
C5931::f5931(($l3 + 16) & 0xFFFFFFFF, $l7);
$t18 = $l3 + 20; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l7 = ((unpack('V', $__astroCompiler_M, $t18)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l1 = unpack('V', $__astroCompiler_M, $t19)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t20 = ($l7 === 0);
if ($t20) { continue 2; }
$l9 = ($l1 + 4) & 0xFFFFFFFF;
$t21 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l8 = unpack('V', $__astroCompiler_M, $t21)[1];
do {
do {
do {
do {
$t22 = $l1; if ($t22 < 0 || $t22 + 1 > $__astroCompiler_N) __oob($t22);
$t23 = ord($__astroCompiler_M[$t22]);
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 1; } elseif ($t23 === 2) { break 2; } else { break 3; }
} while (false);
$t24 = C2561::f2561(($l8 + 8) & 0xFFFFFFFF);
$t25 = $l0 + 84; $t26 = $t24; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$__astroCompiler_M[$t25] = chr($t26 & 255); $__astroCompiler_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroCompiler_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroCompiler_M[$t25 + 3] = chr(($t26 >> 24) & 255);
break 3;
} while (false);
$t27 = C2561::f2561(($l8 + 8) & 0xFFFFFFFF);
$t28 = $l0 + 80; $t29 = $t27; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 2;
} while (false);
$t30 = C2561::f2561(($l8 + 44) & 0xFFFFFFFF);
$l8 = $t30;
$t31 = $l9; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C6162::f6162(($l3 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t31)[1]) + 8) & 0xFFFFFFFF);
do {
do {
$t32 = $l3 + 8; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$l9 = unpack('V', $__astroCompiler_M, $t32)[1];
$t33 = $l3 + 12; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l10 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = C716::f716($l9, $l10, 1096229, 7);
$t35 = $t34;
if ($t35) { break 1; }
$t36 = C716::f716($l9, $l10, 1101784, 6);
$t37 = ($t36 === 0);
if ($t37) { break 2; }
} while (false);
$t38 = $l0 + 84; $t39 = $l8; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
break 2;
} while (false);
$t40 = C2943::f2943($l9, $l10);
$l9 = $t40 & 255;
$t41 = ($l9 === 255);
if ($t41) { break 1; }
$t42 = (($l4 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t43 = $l8; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroCompiler_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
