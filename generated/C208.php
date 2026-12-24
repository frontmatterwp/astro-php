<?php
namespace AstroPHP\Internal\Generated;
final class C208 {
public static function f208($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
C132::f132($l0);
C106::f106($l0);
} while (false);
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
$l1 = ($l0 + 12) & 0xFFFFFFFF;
C1765::f1765($l1);
C1763::f1763($l1);
} while (false);
do {
$t5 = $l0 + 24; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) > 4294967293);
if ($t6) { break 1; }
$l1 = ($l0 + 24) & 0xFFFFFFFF;
C132::f132($l1);
C106::f106($l1);
} while (false);
do {
$t7 = $l0 + 36; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) > 4294967293);
if ($t8) { break 1; }
$l1 = ($l0 + 36) & 0xFFFFFFFF;
C132::f132($l1);
C106::f106($l1);
} while (false);
do {
$t9 = $l0 + 48; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) > 4294967293);
if ($t10) { break 1; }
$l1 = ($l0 + 48) & 0xFFFFFFFF;
C132::f132($l1);
C106::f106($l1);
} while (false);
do {
$t11 = $l0 + 60; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) > 4294967293);
if ($t12) { break 1; }
$l1 = ($l0 + 60) & 0xFFFFFFFF;
C132::f132($l1);
C106::f106($l1);
} while (false);
do {
$t13 = $l0 + 72; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) > 4294967293);
if ($t14) { break 1; }
$l1 = ($l0 + 72) & 0xFFFFFFFF;
C132::f132($l1);
C106::f106($l1);
} while (false);
C84::f84($l0, 88, 4);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
