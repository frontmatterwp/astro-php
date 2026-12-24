<?php
namespace AstroPHP\Internal\Generated;
final class C970 {
public static function f970($l0, $l1, $l2, $l3) {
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
$l16 = 0;
$l4 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l5 = ($l2 + $l3) & 0xFFFFFFFF;
$l6 = ($l5 + 4294967288) & 0xFFFFFFFF;
$t0 = $l1 + 6; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l7 = ord($__astroPHP_M[$t0]);
$l8 = __mul32($l7, 16843009);
$t1 = $l1 + 5; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l9 = ord($__astroPHP_M[$t1]);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l10 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 7; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l11 = (ord($__astroPHP_M[$t3])) & 255;
$l1 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = $l1;
$t4 = ($l3 === $l12);
if ($t4) { break 2; }
$l13 = ($l2 + $l12) & 0xFFFFFFFF;
do {
do {
$l1 = ($l3 - $l12) & 0xFFFFFFFF;
$t5 = ($l1 > 3);
if ($t5) { break 1; }
$l1 = $l1;
$l14 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l14 = $l14;
$t6 = $l14; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ($l7 !== (ord($__astroPHP_M[$t6])));
if ($t7) { break 1; }
$l1 = $l14;
break 4;
} while (false);
$l15 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l15;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t8 = ($l15 === 0);
if ($t8) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t9 = $l13; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l14 = (unpack('V', $__astroPHP_M, $t9)[1]) ^ $l8;
$t10 = (((((16843008 - $l14) & 0xFFFFFFFF) | $l14) & 2155905152) === 2155905152);
if ($t10) { break 1; }
$l1 = $l1;
$l14 = $l13;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l14 = $l14;
$t11 = $l14; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ($l7 !== (ord($__astroPHP_M[$t11])));
if ($t12) { break 1; }
$l1 = $l14;
break 4;
} while (false);
$l15 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l15;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t13 = ($l15 === 0);
if ($t13) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = $l13 & 3;
$l16 = (4 - $l14) & 0xFFFFFFFF;
$l15 = ($l13 + $l16) & 0xFFFFFFFF;
do {
do {
do {
$t14 = ($l1 < 9);
if ($t14) { break 1; }
$l14 = $l15;
$l15 = $l15;
$t15 = (__s32($l16) > __s32((($l1 + 4294967288) & 0xFFFFFFFF)));
if ($t15) { break 3; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l14;
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l14 = (unpack('V', $__astroPHP_M, $t16)[1]) ^ $l8;
$t17 = (((((16843008 - $l14) & 0xFFFFFFFF) | $l14) & 2155905152) !== 2155905152);
if ($t17) { break 3; }
$t18 = (($l1 + 4) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l14 = (unpack('V', $__astroPHP_M, $t18)[1]) ^ $l8;
$t19 = (((((16843008 - $l14) & 0xFFFFFFFF) | $l14) & 2155905152) !== 2155905152);
if ($t19) { break 3; }
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = $l1;
$l15 = $l1;
$t20 = ($l1 <= $l6);
if ($t20) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = ($l16 >= $l1);
if ($t21) { break 5; }
$l1 = ((($l4 + $l14) & 0xFFFFFFFF) - $l12) & 0xFFFFFFFF;
$l14 = $l15;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
do {
$l14 = $l14;
$t22 = $l14; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ($l7 !== (ord($__astroPHP_M[$t22])));
if ($t23) { break 1; }
$l1 = $l14;
break 5;
} while (false);
$l15 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = $l15;
$l14 = ($l14 + 1) & 0xFFFFFFFF;
$t24 = ($l15 === 0);
if ($t24) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = $l1;
} while (false);
$l1 = $l15;
$t25 = ($l1 >= $l5);
if ($t25) { break 3; }
$l1 = $l1;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l1 = $l1;
$t26 = $l1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ($l7 !== (ord($__astroPHP_M[$t26])));
if ($t27) { break 1; }
$l1 = $l1;
break 3;
} while (false);
$l14 = ($l1 + 1) & 0xFFFFFFFF;
$l1 = $l14;
$t28 = ($l14 === $l5);
if ($t28) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l14 = ((($l1 - $l13) & 0xFFFFFFFF) + $l12) & 0xFFFFFFFF;
$t29 = ($l14 < $l10);
if ($t29) { break 1; }
$l15 = ($l14 - $l10) & 0xFFFFFFFF;
$l1 = ($l15 + $l9) & 0xFFFFFFFF;
$t30 = ($l1 < $l15);
if ($t30) { break 1; }
$t31 = ($l1 >= $l3);
if ($t31) { break 1; }
$t32 = (($l2 + $l1) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = ((ord($__astroPHP_M[$t32])) !== $l11);
if ($t33) { break 1; }
$l7 = $l15;
$l1 = 1;
break 4;
} while (false);
$l15 = ($l14 + 1) & 0xFFFFFFFF;
$l1 = $l15;
$t34 = ($l14 < $l3);
if ($t34) { continue 1; }
break;
}
C1872::f1872($l15, $l3, $l3, 1104716);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
} while (false);
$t35 = $l0 + 4; $t36 = $l7; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
