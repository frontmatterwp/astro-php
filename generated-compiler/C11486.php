<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11486 {
public static function f11486($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__astroCompiler_G0 - 32) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$l3 = 65533;
do {
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l4 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l5 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = ($l4 >= $l5);
if ($t2) { break 1; }
do {
do {
do {
do {
do {
do {
$t3 = C11454::f11454($l0);
$t4 = ($t3 & 255) + 1224536; if ($t4 < 0 || $t4 + 1 > $__astroCompiler_N) __oob($t4);
$t5 = ord($__astroCompiler_M[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } else { break 1; }
} while (false);
$l6 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l8 = ($l4 + $l6) & 0xFFFFFFFF;
$t6 = ($l6 > 5);
if ($t6) { break 4; }
$t7 = ($l8 >= $l5);
if ($t7) { break 4; }
$l9 = 208;
do {
do {
do {
$t8 = C11454::f11454($l0);
$l10 = $t8;
$t9 = ($l10 & 255) + 1225560; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ord($__astroCompiler_M[$t9]);
if ($t10 === 0) { break 3; } elseif ($t10 === 1) { break 1; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 8; } else { break 3; }
} while (false);
$l9 = 169;
break 2;
} while (false);
$l9 = 201;
} while (false);
$t11 = $l0 + 20; $t12 = ($l8 + 1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$l7 = ((($l7 << (4 & 31)) & 0xFFFFFFFF) + ((($l9 + $l10) & 0xFFFFFFFF) & 255)) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l0 + 20; $t14 = ($l4 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$__astroCompiler_M[$t13] = chr($t14 & 255); $__astroCompiler_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroCompiler_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroCompiler_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 5;
} while (false);
$t15 = $l0 + 12; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$l6 = unpack('V', $__astroCompiler_M, $t15)[1];
$t16 = $l2 + 28; $t17 = ($l6 + $l5) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$__astroCompiler_M[$t16] = chr($t17 & 255); $__astroCompiler_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroCompiler_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroCompiler_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 24; $t19 = ($l6 + $l4) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$__astroCompiler_M[$t18] = chr($t19 & 255); $__astroCompiler_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroCompiler_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroCompiler_M[$t18 + 3] = chr(($t19 >> 24) & 255);
C315::f315(($l2 + 16) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$t21 = ((unpack('V', $__astroCompiler_M, $t20)[1]) !== 1);
if ($t21) { break 5; }
$t22 = $l2 + 20; if ($t22 < 0 || $t22 + 4 > $__astroCompiler_N) __oob($t22);
$l3 = unpack('V', $__astroCompiler_M, $t22)[1];
$t23 = ($l3 === 4294967295);
if ($t23) { break 5; }
do {
do {
$t24 = ($l3 >= 128);
if ($t24) { break 1; }
$l6 = 1;
break 2;
} while (false);
do {
$t25 = ($l3 >= 2048);
if ($t25) { break 1; }
$l6 = 2;
break 2;
} while (false);
$l6 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$t26 = $l0 + 20; $t27 = ($l6 + $l4) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$__astroCompiler_M[$t26] = chr($t27 & 255); $__astroCompiler_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroCompiler_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroCompiler_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 24; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$t29 = $l0 + 24; $t30 = ((($l6 + ((($l3 < 65536)) ? 4294967295 : 4294967294)) & 0xFFFFFFFF) + (unpack('V', $__astroCompiler_M, $t28)[1])) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$__astroCompiler_M[$t29] = chr($t30 & 255); $__astroCompiler_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroCompiler_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroCompiler_M[$t29 + 3] = chr(($t30 >> 24) & 255);
break 4;
} while (false);
$t31 = ($l8 >= $l5);
if ($t31) { break 2; }
} while (false);
do {
do {
$t32 = C11454::f11454($l0);
$t33 = ($t32 & 255) + 1225816; if ($t33 < 0 || $t33 + 1 > $__astroCompiler_N) __oob($t33);
$t34 = ord($__astroCompiler_M[$t33]);
if ($t34 === 0) { break 1; } elseif ($t34 === 1) { break 2; } elseif ($t34 === 2) { break 3; } else { break 1; }
} while (false);
$t35 = $l0 + 20; $t36 = ($l8 + 1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
break 2;
} while (false);
C11453::f11453($l0);
} while (false);
$t37 = ($l7 === 0);
if ($t37) { break 1; }
$l6 = ((((($l7 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l7;
$l3 = (($l6 === 4294967295)) ? 65533 : $l6;
} while (false);
$t38 = $l2 + 24; $t39 = 0; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
C5970::f5970(($l2 + 8) & 0xFFFFFFFF, $l3, ($l2 + 24) & 0xFFFFFFFF);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$t41 = $l2 + 12; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
C11430::f11430($l1, unpack('V', $__astroCompiler_M, $t40)[1], unpack('V', $__astroCompiler_M, $t41)[1]);
$__astroCompiler_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
C11809::f11809(1228328);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
