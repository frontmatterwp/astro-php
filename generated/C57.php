<?php
namespace AstroPHP\Internal\Generated;
final class C57 {
public static function f57($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
do {
$t0 = ((($l2 + 4294967295) & 0xFFFFFFFF) >= $l1);
if ($t0) { break 1; }
do {
$t1 = ($l2 === $l1);
if ($t1) { break 1; }
$l4 = ($l0 + (__mul32($l1, 20))) & 0xFFFFFFFF;
$l1 = 20;
$l5 = $l0;
$l2 = __mul32($l2, 20);
$l6 = ($l0 + $l2) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l5;
$l8 = $l1;
do {
$l9 = $l6;
$t2 = $l9 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l10 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = (($l9 + 4294967288) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l9 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l11 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = (($l9 + 4294967284) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = (((($l11 === $l1)) ? ((int)(($l10 < (unpack('V', $__astroPHP_M, $t3)[1])))) : ((int)(($l11 < $l1)))) !== 1);
if ($t6) { break 1; }
$t7 = $l9; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l15 = unpack('P', $__astroPHP_M, $t7)[1];
$l6 = ($l9 + 4294967276) & 0xFFFFFFFF;
$t8 = $l6; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l9; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l6 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l9 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l9 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l12 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l6 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l9 + 16; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = $l8;
$l5 = $l7;
$l13 = $l9;
$l14 = $l6;
do {
$t18 = ($l6 === $l0);
if ($t18) { break 1; }
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l14 = $l1;
$l6 = $l5;
$l5 = ($l6 + $l2) & 0xFFFFFFFF;
$l1 = ($l5 + 4294967276) & 0xFFFFFFFF;
$t19 = (($l5 + 4294967268) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (($l5 + 4294967264) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l13 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = (((($l11 === $l13)) ? ((int)(($l10 < (unpack('V', $__astroPHP_M, $t19)[1])))) : ((int)(($l11 < $l13)))) === 0);
if ($t21) { break 2; }
$l5 = ((($l6 + $l2) & 0xFFFFFFFF) + 4294967256) & 0xFFFFFFFF;
$t22 = $l5 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 16; $t24 = unpack('V', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 8; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l5; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l1; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$l13 = ($l14 + 20) & 0xFFFFFFFF;
$l1 = $l13;
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l5 = $l6;
$t31 = ($l2 === $l13);
if ($t31) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l5;
$l14 = $l1;
break 2;
} while (false);
$l1 = ($l6 + $l2) & 0xFFFFFFFF;
$l13 = $l1;
$l14 = ($l1 + 4294967276) & 0xFFFFFFFF;
} while (false);
$t32 = $l14; $t33 = $l15; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$l1 = $l13;
$t34 = (($l1 + 4294967292) & 0xFFFFFFFF); $t35 = $l12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = (($l1 + 4294967288) & 0xFFFFFFFF); $t37 = $l10; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = (($l1 + 4294967284) & 0xFFFFFFFF); $t39 = $l11; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
$l1 = ($l8 + 4294967276) & 0xFFFFFFFF;
$l5 = ($l7 + 20) & 0xFFFFFFFF;
$l11 = ($l9 + 20) & 0xFFFFFFFF;
$l6 = $l11;
$t40 = ($l11 !== $l4);
if ($t40) { continue 1; }
break;
}
} while (false);
return;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
