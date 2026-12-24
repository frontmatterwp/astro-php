<?php
namespace AstroPHP\Internal\Generated;
final class C969 {
public static function f969($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
do {
do {
$t0 = ($l4 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = ord($__astroPHP_M[$t1]);
do {
do {
$t2 = ($l4 < 4);
if ($t2) { break 1; }
do {
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = __mul32($l1, 16843009);
$l8 = (unpack('V', $__astroPHP_M, $t3)[1]) ^ $l7;
$t4 = (((((16843008 - $l8) & 0xFFFFFFFF) | $l8) & 2155905152) === 2155905152);
if ($t4) { break 1; }
$l4 = $l4;
$l7 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l7 = $l7;
$t5 = $l7; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ($l1 !== (ord($__astroPHP_M[$t5])));
if ($t6) { break 1; }
$l7 = $l7;
break 5;
} while (false);
$l8 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l8;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = ($l8 === 0);
if ($t7) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = $l3 & 3;
$l8 = (4 - $l9) & 0xFFFFFFFF;
$l10 = ($l3 + $l8) & 0xFFFFFFFF;
do {
do {
do {
$t8 = ($l4 < 9);
if ($t8) { break 1; }
$l9 = ($l3 + $l4) & 0xFFFFFFFF;
$t9 = (__s32($l8) <= __s32((($l4 + 4294967288) & 0xFFFFFFFF)));
if ($t9) { break 2; }
$l10 = $l10;
break 3;
} while (false);
$t10 = ($l8 >= $l4);
if ($t10) { break 5; }
$l4 = ((($l4 + $l9) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l7 = $l10;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
do {
$l7 = $l7;
$t11 = $l7; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 !== (ord($__astroPHP_M[$t11])));
if ($t12) { break 1; }
$l7 = $l7;
break 6;
} while (false);
$l8 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l8;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t13 = ($l8 === 0);
if ($t13) { break 6; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l11 = ($l9 + 4294967288) & 0xFFFFFFFF;
$l8 = $l10;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l8;
$t14 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l8 = (unpack('V', $__astroPHP_M, $t14)[1]) ^ $l7;
$t15 = (((((16843008 - $l8) & 0xFFFFFFFF) | $l8) & 2155905152) !== 2155905152);
if ($t15) { break 2; }
$t16 = (($l4 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l8 = (unpack('V', $__astroPHP_M, $t16)[1]) ^ $l7;
$t17 = (((((16843008 - $l8) & 0xFFFFFFFF) | $l8) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l8 = $l4;
$l10 = $l4;
$t18 = ($l4 <= $l11);
if ($t18) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l4;
} while (false);
$l4 = $l10;
$t19 = ($l4 >= $l9);
if ($t19) { break 3; }
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l4 = $l4;
$t20 = $l4; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ($l1 !== (ord($__astroPHP_M[$t20])));
if ($t21) { break 1; }
$l7 = $l4;
break 4;
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l7;
$t22 = ($l7 === $l9);
if ($t22) { break 4; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l3;
$t23 = $l3; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ($l1 === (ord($__astroPHP_M[$t23])));
if ($t24) { break 1; }
$t25 = ($l4 === 1);
if ($t25) { break 2; }
do {
$t26 = $l3 + 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = ($l1 !== (ord($__astroPHP_M[$t26])));
if ($t27) { break 1; }
$l7 = ($l3 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t28 = ($l4 === 2);
if ($t28) { break 2; }
$l7 = 0;
$t29 = $l3 + 2; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$t30 = ($l1 !== (ord($__astroPHP_M[$t29])));
if ($t30) { break 3; }
$l7 = ($l3 + 2) & 0xFFFFFFFF;
} while (false);
$l4 = ($l7 - $l3) & 0xFFFFFFFF;
$l7 = 1;
break 2;
} while (false);
$l7 = 0;
} while (false);
$t31 = $l0 + 4; $t32 = $l4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
