<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7398 {
public static function f7398($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroCompiler_G0 - 112) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l4;
do {
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ($l3 !== $l1);
if ($t1) { break 2; }
$t2 = C11702::f11702($l2, $l0, $l3);
$l5 = (int)(($t2 === 0));
break 2;
} while (false);
C11803::f11803(($l4 + 48) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
$t3 = $l4 + 48; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$t4 = unpack('V', $__astroCompiler_M, $t3)[1];
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 3; } else { break 1; }
} while (false);
$l3 = 0;
$t5 = $l4 + 62; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ord($__astroCompiler_M[$t5]);
if ($t6) { break 5; }
$t7 = $l4 + 96; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$l6 = unpack('V', $__astroCompiler_M, $t7)[1];
$t8 = $l4 + 100; if ($t8 < 0 || $t8 + 4 > $__astroCompiler_N) __oob($t8);
$l0 = unpack('V', $__astroCompiler_M, $t8)[1];
$t9 = $l4 + 52; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l1 = unpack('V', $__astroCompiler_M, $t9)[1];
$t10 = $l4 + 60; if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$l5 = ord($__astroCompiler_M[$t10]);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
C974::f974(($l4 + 16) & 0xFFFFFFFF, $l1, $l6, $l0);
$t11 = $l4 + 16; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l3 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l3 === 0);
if ($t12) { break 4; }
$t13 = $l4 + 20; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l2 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l4 + 36; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l4 + 40; $t17 = ($l3 + $l2) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
C315::f315(($l4 + 8) & 0xFFFFFFFF, ($l4 + 36) & 0xFFFFFFFF);
do {
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$t19 = (((unpack('V', $__astroCompiler_M, $t18)[1]) & 1) === 0);
if ($t19) { break 1; }
$t20 = $l5 & 1;
if ($t20) { break 6; }
$l5 = 1;
$l3 = 1;
do {
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$l2 = unpack('V', $__astroCompiler_M, $t21)[1];
$t22 = ($l2 < 128);
if ($t22) { break 1; }
$l3 = 2;
$t23 = ($l2 < 2048);
if ($t23) { break 1; }
$l3 = (($l2 < 65536)) ? 3 : 4;
} while (false);
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l3 = 0;
$t24 = $l5 & 1;
if ($t24) { break 4; }
break 5;
} while (false);
do {
$t25 = $l4 + 100; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l1 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = $l4 + 52; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l3 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l1 > $l3);
if ($t27) { break 1; }
$t28 = $l4 + 36; $t29 = 0; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$__astroCompiler_M[$t28] = chr($t29 & 255); $__astroCompiler_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroCompiler_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroCompiler_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 6;
} while (false);
$t30 = $l4 + 60; if ($t30 < 0 || $t30 + 1 > $__astroCompiler_N) __oob($t30);
$t31 = $l4 + 96; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
C91::f91(($l4 + 24) & 0xFFFFFFFF, ord($__astroCompiler_M[$t30]), ((unpack('V', $__astroCompiler_M, $t31)[1]) + $l3) & 0xFFFFFFFF, ($l1 - $l3) & 0xFFFFFFFF);
$t32 = $l4 + 24; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$t33 = $l4 + 36; $t34 = unpack('V', $__astroCompiler_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
break 5;
} while (false);
$l3 = ($l4 + 56) & 0xFFFFFFFF;
$t35 = $l4 + 108; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$l1 = unpack('V', $__astroCompiler_M, $t35)[1];
$t36 = $l4 + 104; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$l5 = unpack('V', $__astroCompiler_M, $t36)[1];
$t37 = $l4 + 100; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$l2 = unpack('V', $__astroCompiler_M, $t37)[1];
$t38 = $l4 + 96; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$l0 = unpack('V', $__astroCompiler_M, $t38)[1];
do {
$t39 = $l4 + 84; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$t40 = ((unpack('V', $__astroCompiler_M, $t39)[1]) === 4294967295);
if ($t40) { break 1; }
C7399::f7399(($l4 + 36) & 0xFFFFFFFF, $l3, $l0, $l2, $l5, $l1, 0);
break 5;
} while (false);
C7399::f7399(($l4 + 36) & 0xFFFFFFFF, $l3, $l0, $l2, $l5, $l1, 1);
break 4;
} while (false);
C11805::f11805($l6, $l0, $l1, $l0, 1220032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
} while (false);
$t41 = $l4 + 36; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
$t43 = $l4 + 36; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$l5 = unpack('V', $__astroCompiler_M, $t43)[1];
} while (false);
$__astroCompiler_G0 = ($l4 + 112) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
