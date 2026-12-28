<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11822 {
public static function f11822($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = ($l1 < 131072);
if ($t0) { break 1; }
$t1 = $l0; $t2 = 4294967295; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$__astroCompiler_M[$t1] = chr($t2 & 255); $__astroCompiler_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroCompiler_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroCompiler_M[$t1 + 3] = chr(($t2 >> 24) & 255);
return;
} while (false);
$l3 = ($l2 + (__mul32(($l1 >> (16 & 31)), 24))) & 0xFFFFFFFF;
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l4 = unpack('V', $__astroCompiler_M, $t3)[1];
$l2 = 0;
do {
do {
do {
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l5 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = $l5;
if ($t5 === 0) { break 3; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = 0;
$l6 = $l1 & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l5 >> (1 & 31);
$l8 = ($l7 + $l2) & 0xFFFFFFFF;
$t6 = (($l4 + (__mul32($l8, 6))) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 2 > $__astroCompiler_N) __oob($t6);
$l2 = ((((ord($__astroCompiler_M[$t6]) | (ord($__astroCompiler_M[$t6 + 1]) << 8))) > $l6)) ? $l2 : $l8;
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$t7 = ($l5 > 1);
if ($t7) { continue 1; }
break;
}
} while (false);
$l2 = ($l4 + (__mul32($l2, 6))) & 0xFFFFFFFF;
$t8 = $l2; if ($t8 < 0 || $t8 + 2 > $__astroCompiler_N) __oob($t8);
$l5 = (ord($__astroCompiler_M[$t8]) | (ord($__astroCompiler_M[$t8 + 1]) << 8));
$l7 = $l1 & 65535;
$t9 = ($l5 > $l7);
if ($t9) { break 1; }
$t10 = (($l2 + 2) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroCompiler_N) __oob($t10);
$t11 = (((($l5 + (ord($__astroCompiler_M[$t10]))) & 0xFFFFFFFF) & 65535) < $l7);
if ($t11) { break 1; }
$t12 = $l2 + 3; if ($t12 < 0 || $t12 + 1 > $__astroCompiler_N) __oob($t12);
$t13 = (($l5 ^ $l1) & (ord($__astroCompiler_M[$t12]))) & 1;
if ($t13) { break 1; }
$t14 = $l0 + 4; $t15 = 0; if ($t14 < 0 || $t14 + 8 > $__astroCompiler_N) __oob($t14);
__st64($__astroCompiler_M, $t14, $t15);
$t16 = $l2 + 4; if ($t16 < 0 || $t16 + 2 > $__astroCompiler_N) __oob($t16);
$t17 = $l0; $t18 = ($l1 & 65536) | (((((ord($__astroCompiler_M[$t16]) | (ord($__astroCompiler_M[$t16 + 1]) << 8))) + $l1) & 0xFFFFFFFF) & 65535); if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$__astroCompiler_M[$t17] = chr($t18 & 255); $__astroCompiler_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroCompiler_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroCompiler_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
$t19 = $l3 + 8; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$l4 = unpack('V', $__astroCompiler_M, $t19)[1];
$l2 = 0;
do {
do {
do {
do {
do {
do {
$t20 = $l3 + 12; if ($t20 < 0 || $t20 + 4 > $__astroCompiler_N) __oob($t20);
$l5 = unpack('V', $__astroCompiler_M, $t20)[1];
$t21 = $l5;
if ($t21 === 0) { break 3; } elseif ($t21 === 1) { break 2; } else { break 1; }
} while (false);
$l2 = 0;
$l6 = $l1 & 65535;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l5 >> (1 & 31);
$l8 = ($l7 + $l2) & 0xFFFFFFFF;
$t22 = (($l4 + (($l8 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t22 < 0 || $t22 + 2 > $__astroCompiler_N) __oob($t22);
$l2 = ((((ord($__astroCompiler_M[$t22]) | (ord($__astroCompiler_M[$t22 + 1]) << 8))) > $l6)) ? $l2 : $l8;
$l5 = ($l5 - $l7) & 0xFFFFFFFF;
$t23 = ($l5 > 1);
if ($t23) { continue 1; }
break;
}
} while (false);
$l2 = ($l4 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t24 = $l2; if ($t24 < 0 || $t24 + 2 > $__astroCompiler_N) __oob($t24);
$t25 = (((ord($__astroCompiler_M[$t24]) | (ord($__astroCompiler_M[$t24 + 1]) << 8))) === ($l1 & 65535));
if ($t25) { break 2; }
} while (false);
$t26 = $l3 + 20; if ($t26 < 0 || $t26 + 4 > $__astroCompiler_N) __oob($t26);
$l2 = unpack('V', $__astroCompiler_M, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 3; }
$l5 = ($l2 << (4 & 31)) & 0xFFFFFFFF;
$t28 = $l3 + 16; if ($t28 < 0 || $t28 + 4 > $__astroCompiler_N) __oob($t28);
$l2 = unpack('V', $__astroCompiler_M, $t28)[1];
$l7 = $l1 & 65535;
break 2;
} while (false);
$l5 = $l1 & 65536;
$t29 = $l2 + 6; if ($t29 < 0 || $t29 + 2 > $__astroCompiler_N) __oob($t29);
$t30 = $l0 + 8; $t31 = $l5 | ((ord($__astroCompiler_M[$t29]) | (ord($__astroCompiler_M[$t29 + 1]) << 8))); if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 4; if ($t32 < 0 || $t32 + 2 > $__astroCompiler_N) __oob($t32);
$t33 = $l0 + 4; $t34 = $l5 | ((ord($__astroCompiler_M[$t32]) | (ord($__astroCompiler_M[$t32 + 1]) << 8))); if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$__astroCompiler_M[$t33] = chr($t34 & 255); $__astroCompiler_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroCompiler_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroCompiler_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 2; if ($t35 < 0 || $t35 + 2 > $__astroCompiler_N) __oob($t35);
$t36 = $l0; $t37 = $l5 | ((ord($__astroCompiler_M[$t35]) | (ord($__astroCompiler_M[$t35 + 1]) << 8))); if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
return;
} while (false);
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t38 = $l2; if ($t38 < 0 || $t38 + 2 > $__astroCompiler_N) __oob($t38);
$t39 = (((ord($__astroCompiler_M[$t38]) | (ord($__astroCompiler_M[$t38 + 1]) << 8))) === $l7);
if ($t39) { break 2; }
$l2 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967280) & 0xFFFFFFFF;
$t40 = ($l5 === 0);
if ($t40) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t41 = (($l2 + 12) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$t42 = $l0 + 8; $t43 = unpack('V', $__astroCompiler_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = (($l2 + 4) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 8 > $__astroCompiler_N) __oob($t44);
$t45 = $l0; $t46 = unpack('P', $__astroCompiler_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroCompiler_N) __oob($t45);
__st64($__astroCompiler_M, $t45, $t46);
return;
} while (false);
$t47 = $l0; $t48 = 4294967295; if ($t47 < 0 || $t47 + 4 > $__astroCompiler_N) __oob($t47);
$__astroCompiler_M[$t47] = chr($t48 & 255); $__astroCompiler_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroCompiler_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroCompiler_M[$t47 + 3] = chr(($t48 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
