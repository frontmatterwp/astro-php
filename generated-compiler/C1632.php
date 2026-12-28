<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C1632 {
public static function f1632($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l3;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$t1 = ((unpack('V', $__astroCompiler_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 64; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$t3 = ((unpack('V', $__astroCompiler_M, $t2)[1]) === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$l4 = ord($__astroCompiler_M[$t4]);
$t5 = ($l4 + 4294967270) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 7; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 7; } elseif ($t5 === 5) { break 5; } else { break 1; }
} while (false);
do {
do {
do {
$t6 = ($l4 + 4294967284) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 9; } elseif ($t6 === 2) { break 9; } elseif ($t6 === 3) { break 2; } elseif ($t6 === 4) { break 3; } else { break 8; }
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = (unpack('V', $__astroCompiler_M, $t7)[1]) + 8; if ($t8 < 0 || $t8 + 1 > $__astroCompiler_N) __oob($t8);
$t9 = ((ord($__astroCompiler_M[$t8])) !== 50);
if ($t9) { break 8; }
C2840::f2840($l0, $l1, $l2);
break 8;
} while (false);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroCompiler_N) __oob($t10);
$l1 = unpack('V', $__astroCompiler_M, $t10)[1];
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$t12 = ((ord($__astroCompiler_M[$t11])) !== 50);
if ($t12) { break 7; }
C2814::f2814($l0, $l1, $l2);
break 7;
} while (false);
C2823::f2823(($l3 + 32) & 0xFFFFFFFF, $l0, $l1, $l2);
$t13 = $l3 + 32; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l0 = ord($__astroCompiler_M[$t13]);
$t14 = ($l0 === 255);
if ($t14) { break 6; }
$t15 = $l3 + 36; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$t16 = $l3 + 40; if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$t17 = $l3 + 44; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
C2809::f2809($l3, $l0, unpack('V', $__astroCompiler_M, $t15)[1], ord($__astroCompiler_M[$t16]), unpack('V', $__astroCompiler_M, $t17)[1], $l2);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = $l1 + 4; $t20 = unpack('V', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; $t22 = 18; if ($t21 < 0 || $t21 + 1 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255);
break 6;
} while (false);
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l1 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = $l1 + 8; if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$t25 = ((ord($__astroCompiler_M[$t24])) !== 50);
if ($t25) { break 5; }
$t26 = $l1 + 12; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
C2844::f2844(($l3 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t26)[1], $l2);
$t27 = $l3 + 8; if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$l0 = ord($__astroCompiler_M[$t27]);
$t28 = $l3 + 12; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l1 + 12; $t30 = unpack('V', $__astroCompiler_M, $t28)[1]; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 8; $t32 = $l0; if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255);
break 5;
} while (false);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l4 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = $l4 + 20; if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = ((ord($__astroCompiler_M[$t34])) !== 6);
if ($t35) { break 4; }
$t36 = $l4 + 8; if ($t36 < 0 || $t36 + 1 > $__astroCompiler_N) __oob($t36);
$t37 = ((ord($__astroCompiler_M[$t36])) !== 16);
if ($t37) { break 4; }
C2829::f2829($l0, $l1, $l2);
break 4;
} while (false);
$t38 = $l1 + 4; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$t39 = (unpack('V', $__astroCompiler_M, $t38)[1]) + 8; if ($t39 < 0 || $t39 + 1 > $__astroCompiler_N) __oob($t39);
$t40 = ((ord($__astroCompiler_M[$t39])) !== 50);
if ($t40) { break 3; }
C2833::f2833($l0, $l1, $l2);
break 3;
} while (false);
$t41 = $l2 + 352; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C2616::f2616(($l3 + 24) & 0xFFFFFFFF, $l1, unpack('V', $__astroCompiler_M, $t41)[1]);
$t42 = $l3 + 24; if ($t42 < 0 || $t42 + 1 > $__astroCompiler_N) __oob($t42);
$t43 = ((ord($__astroCompiler_M[$t42])) !== 31);
if ($t43) { break 3; }
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 4 > $__astroCompiler_N) __oob($t44);
C2841::f2841(($l3 + 16) & 0xFFFFFFFF, $l0, unpack('V', $__astroCompiler_M, $t44)[1], $l2);
$t45 = $l3 + 16; if ($t45 < 0 || $t45 + 1 > $__astroCompiler_N) __oob($t45);
$l0 = ord($__astroCompiler_M[$t45]);
$t46 = $l3 + 20; if ($t46 < 0 || $t46 + 4 > $__astroCompiler_N) __oob($t46);
$t47 = $l1 + 4; $t48 = unpack('V', $__astroCompiler_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l1; $t50 = $l0; if ($t49 < 0 || $t49 + 1 > $__astroCompiler_N) __oob($t49);
$__astroCompiler_M[$t49] = chr($t50 & 255);
break 2;
} while (false);
$t51 = ($l4 !== 50);
if ($t51) { break 1; }
C2837::f2837($l0, $l1, $l2);
} while (false);
$__astroCompiler_G0 = ($l3 + 48) & 0xFFFFFFFF;
return;
} while (false);
C11753::f11753(1094512, 40, 1098408);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
