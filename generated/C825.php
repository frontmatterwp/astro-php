<?php
namespace AstroPHP\Internal\Generated;
final class C825 {
public static function f825($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = ($l2 < $l3);
if ($t0) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$t1 = C972::f972($l3, $l2);
$l4 = $t1;
$t2 = ($l4 > 3);
if ($t2) { break 1; }
$l4 = $l3;
$l5 = $l1 & 255;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l2;
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 !== (ord($__astroPHP_M[$t3])));
if ($t4) { break 1; }
$l3 = $l2;
$l2 = 1;
break 4;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l1;
$t5 = ($l1 !== $l3);
if ($t5) { continue 1; }
break;
}
$l3 = $l4;
$l2 = 0;
break 2;
} while (false);
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = __mul32(($l1 & 255), 16843009);
$l6 = (unpack('V', $__astroPHP_M, $t6)[1]) ^ $l5;
$t7 = (((((16843008 - $l6) & 0xFFFFFFFF) | $l6) & 2155905152) === 2155905152);
if ($t7) { break 1; }
$l4 = $l3;
$l5 = $l1 & 255;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l2;
$t8 = $l2; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ($l5 !== (ord($__astroPHP_M[$t8])));
if ($t9) { break 1; }
$l3 = $l2;
$l2 = 1;
break 4;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l1;
$t10 = ($l1 !== $l3);
if ($t10) { continue 1; }
break;
}
$l3 = $l4;
$l2 = 0;
break 2;
} while (false);
$l2 = (($l2 & 4294967292) + 4) & 0xFFFFFFFF;
do {
do {
do {
$t11 = ($l4 < 9);
if ($t11) { break 1; }
$l7 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t12 = ($l2 <= $l7);
if ($t12) { break 2; }
$l6 = $l2;
break 3;
} while (false);
do {
$t13 = ($l2 < $l3);
if ($t13) { break 1; }
$l3 = $l2;
$l2 = 0;
break 4;
} while (false);
$l4 = $l3;
$l5 = $l1 & 255;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l2;
$t14 = $l2; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = ($l5 !== (ord($__astroPHP_M[$t14])));
if ($t15) { break 1; }
$l3 = $l2;
$l2 = 1;
break 5;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l1;
$t16 = ($l1 !== $l3);
if ($t16) { continue 1; }
break;
}
$l3 = $l4;
$l2 = 0;
break 3;
} while (false);
$l4 = $l2;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l4;
$t17 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l4 = (unpack('V', $__astroPHP_M, $t17)[1]) ^ $l5;
$t18 = (((((16843008 - $l4) & 0xFFFFFFFF) | $l4) & 2155905152) !== 2155905152);
if ($t18) { break 2; }
$t19 = (($l2 + 4) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l4 = (unpack('V', $__astroPHP_M, $t19)[1]) ^ $l5;
$t20 = (((((16843008 - $l4) & 0xFFFFFFFF) | $l4) & 2155905152) !== 2155905152);
if ($t20) { break 2; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = $l2;
$l6 = $l2;
$t21 = ($l2 <= $l7);
if ($t21) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = $l2;
} while (false);
do {
$l2 = $l6;
$t22 = ($l2 < $l3);
if ($t22) { break 1; }
$l3 = $l2;
$l2 = 0;
break 2;
} while (false);
$l4 = $l3;
$l5 = $l1 & 255;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l2;
$t23 = $l2; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ($l5 !== (ord($__astroPHP_M[$t23])));
if ($t24) { break 1; }
$l3 = $l2;
$l2 = 1;
break 3;
} while (false);
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$l2 = $l1;
$t25 = ($l1 !== $l3);
if ($t25) { continue 1; }
break;
}
$l3 = $l4;
$l2 = 0;
} while (false);
$t26 = $l0 + 4; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0; $t29 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
