<?php
namespace AstroPHP\Internal\Generated;
final class C207 {
public static function f207($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ((__s32($l2) < __s32(0))) ? ($l2 ^ 2147483648) : 2;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l0 + 160; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 160; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = ($l3 === 0);
if ($t5) { break 3; }
$t6 = $l0 + 156; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t7 = $l4;
if ($t7) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l0 + 160; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 < $l3);
if ($t10) { break 2; }
$t11 = $l0 + 160; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l4 === $l3);
if ($t13) { break 2; }
$t14 = $l0 + 156; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = ((unpack('V', $__astroPHP_M, $t14)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l4 - $l3) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t15 = $l4;
if ($t15) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$l6 = ($l0 + 152) & 0xFFFFFFFF;
do {
$t16 = $l0 + 160; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = $l0 + 156; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
C208::f208($l2);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t19 = $l4;
if ($t19) { continue 1; }
break;
}
} while (false);
C112::f112($l6, 4, 4);
$t20 = $l5 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 8; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l6; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
} while (false);
do {
$t26 = $l1 + 32; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l0 + 36; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l2 >= (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = $l0 + 36; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l0 + 72; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l1; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 64; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l1 + 28; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l0 + 56; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l1 + 36; if ($t40 < 0 || $t40 + 2 > $__astroPHP_N) __oob($t40);
$t41 = $l0 + 206; $t42 = (ord($__astroPHP_M[$t40]) | (ord($__astroPHP_M[$t40 + 1]) << 8)); if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
